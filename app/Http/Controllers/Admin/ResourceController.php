<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class ResourceController extends Controller
{
    use HandlesImages;

    protected string $model;
    protected string $route;
    protected string $title;
    protected array $fields;

    /** Kolom pengurut daftar admin (null = terbaru dibuat). */
    protected ?string $orderColumn = null;

    /** Field form; subclass boleh menimpa untuk mengisi pilihan (select) dari database. */
    protected function resolvedFields(): array
    {
        return $this->fields;
    }

    public function index()
    {
        $items = ($this->model)::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id') // yang baru ditambahkan selalu paling atas
            ->paginate(15);

        return view(
            'admin.crud.index',
            $this->data(compact('items'))
        );
    }

    public function create(Request $request)
    {
        return view(
            $request->boolean('modal') ? 'admin.crud.modal' : 'admin.crud.form',
            $this->data([
                'item' => new $this->model,
            ])
        );
    }

    public function store(Request $request)
    {
        ($this->model)::create(
            $this->payload($request)
        );

        return redirect()
            ->route("admin.{$this->route}.index")
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $item = ($this->model)::findOrFail($id);

        return view(
            'admin.crud.show',
            $this->data(compact('item'))
        );
    }

    public function edit(Request $request, int $id)
    {
        $item = ($this->model)::findOrFail($id);

        return view(
            $request->boolean('modal') ? 'admin.crud.modal' : 'admin.crud.form',
            $this->data(compact('item'))
        );
    }

    public function update(Request $request, int $id)
    {
        $item = ($this->model)::findOrFail($id);

        $item->update(
            $this->payload($request, $item)
        );

        return redirect()
            ->route("admin.{$this->route}.index")
            ->with('success', 'Perubahan berhasil disimpan.');
    }

    public function destroy(int $id)
    {
        $item = ($this->model)::findOrFail($id);

        $this->deleteImage($item);

        $item->delete();

        return back()->with(
            'success',
            'Data berhasil dihapus.'
        );
    }

    private function data(array $extra = []): array
    {
        return array_merge(
            [
                'fields' => $this->resolvedFields(),
                'route' => $this->route,
                'title' => $this->title,
            ],
            $extra
        );
    }

    private function payload(
        Request $request,
        ?Model $item = null
    ): array {
        $fields = $this->resolvedFields();
        $rules = [];
        $imageField = null;

        foreach ($fields as $name => $field) {
            if (($field['type'] ?? '') === 'image') {
                $rules = array_merge($rules, $this->imageRules());
                $imageField = $name;
            } elseif (($field['type'] ?? '') === 'checkbox') {
                $rules[$name] = [
                    'nullable',
                    'boolean',
                ];
            } elseif (($field['type'] ?? '') === 'number') {
                $rules[$name] = ($field['required'] ?? false ? 'required' : 'nullable') . '|integer|min:0|max:100000';
            } elseif (($field['type'] ?? '') === 'select') {
                $rules[$name] = [
                    $field['required'] ?? false ? 'required' : 'nullable',
                    Rule::in(array_keys($field['options'] ?? [])),
                ];
            } elseif (($field['type'] ?? '') === 'date') {
                $rules[$name] = [$field['required'] ?? false ? 'required' : 'nullable', 'date'];
            } elseif (($field['type'] ?? '') === 'datetime-local') {
                $rules[$name] = [
                    $field['required'] ?? false
                        ? 'required'
                        : 'nullable',
                    'date',
                ];
            } else {
                $rules[$name] = [
                    $field['required'] ?? false
                        ? 'required'
                        : 'nullable',
                    'string',
                    'max:' . ($field['max'] ?? (($field['type'] ?? '') === 'textarea' ? 20000 : 255)),
                ];
            }
        }

        $data = $request->validate($rules, $this->imageMessages());

        foreach ($fields as $name => $field) {
            if (($field['type'] ?? '') === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }

            // angka kosong -> nilai bawaan (kolom NOT NULL tidak boleh menerima null)
            if (($field['type'] ?? '') === 'number' && ($data[$name] ?? null) === null && array_key_exists('default', $field)) {
                $data[$name] = $field['default'];
            }
        }

        // Konten baru tanpa tanggal terbit = terbit sekarang, supaya langsung di urutan paling atas situs
        if (! $item && empty($data['published_at']) && \Illuminate\Support\Facades\Schema::hasColumn((new $this->model)->getTable(), 'published_at')) {
            $data['published_at'] = now();
        }

        if ($imageField) {
            unset($data['images'], $data['remove_images']);

            $data = array_merge($data, $this->syncImages(
                $request,
                $item,
                $imageField,
                (bool) ($fields[$imageField]['required'] ?? false)
            ));
        }

        if (array_key_exists('slug', $fields)) {
            if ($item?->exists && blank($data['slug'] ?? null)) {
                // Edit tanpa mengubah slug: pertahankan URL lama agar tautan publik tidak putus
                $data['slug'] = $item->slug;
            } else {
                $data['slug'] = Str::slug(
                    ($data['slug'] ?? null)
                        ?: ($data['title'] ?? $data['name'] ?? 'item')
                ) . '-' . substr(md5(microtime()), 0, 6);
            }
        }

        return $data;
    }

    private function deleteImage(Model $item): void
    {
        $this->deleteAllImages($item);
    }
}
