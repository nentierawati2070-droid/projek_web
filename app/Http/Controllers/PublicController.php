<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\{
    Agenda,
    Aplikasi,
    Artikel,
    Berita,
    Eskul,
    EskulKegiatan,
    Galeri,
    Kegiatan,
    Pesan,
    Profil,
    Staf,
    Wawasan
};
use App\Support\Schedule;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'profil' => Profil::first(),

            'artikels' => Artikel::published()
                ->latest('published_at')
                ->take(3)
                ->get(),

            'beritas' => Berita::published()
                ->latest('published_at')
                ->take(3)
                ->get(),

            'agendas' => Agenda::published()
                ->where('start_at', '>=', now()->startOfDay())
                ->orderBy('start_at')
                ->take(4)
                ->get(),

            'upcoming' => Schedule::upcoming(10),
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'profil' => Profil::first(),
        ]);
    }

    public function aboutMe()
    {
        return view('public.about-me', [
            'items' => Staf::published()
                ->latest()
                ->get(),
        ]);
    }

    public function wawasan(Request $request)
    {
        return $this->listing(
            Wawasan::class,
            'Wawasan Keislaman',
            $request
        );
    }

    public function artikel(Request $request)
    {
        return $this->listing(
            Artikel::class,
            'Artikel Keislaman',
            $request
        );
    }

    public function kegiatan(Request $request)
    {
        return $this->listing(
            Kegiatan::class,
            'Kegiatan Keislaman',
            $request,
            'event_at'
        );
    }

    public function berita(Request $request)
    {
        return $this->listing(
            Berita::class,
            'Berita Sekolah',
            $request
        );
    }

    private function listing(
        string $model,
        string $title,
        Request $request,
        string $dateColumn = 'published_at'
    ) {
        $query = $model::published();

        if ($request->filled('kategori')) {
            $query->where(
                'category',
                $request->string('kategori')
            );
        }

        if ($dateColumn === 'event_at') {
            $from = now()->startOfDay()->toDateTimeString();

            $query->orderByRaw('CASE WHEN event_at IS NOT NULL AND event_at >= ? THEN 0 ELSE 1 END', [$from])
                ->orderByRaw('CASE WHEN event_at >= ? THEN event_at END ASC', [$from])
                ->orderByDesc('event_at');
        } else {
            $query->orderByDesc($dateColumn);
        }

        $items = $query
            ->paginate(9)
            ->withQueryString();

        $categories = $model::published()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view(
            'public.listing',
            compact('items', 'categories', 'title')
        );
    }

    public function wawasanShow(Wawasan $wawasan)
    {
        return $this->detail(
            $wawasan,
            'Wawasan Keislaman'
        );
    }

    public function artikelShow(Artikel $artikel)
    {
        return $this->detail(
            $artikel,
            'Artikel Keislaman'
        );
    }

    public function kegiatanShow(Kegiatan $kegiatan)
    {
        return $this->detail(
            $kegiatan,
            'Kegiatan Keislaman'
        );
    }

    public function beritaShow(Berita $berita)
    {
        return $this->detail(
            $berita,
            'Berita Sekolah'
        );
    }

    private function detail($item, string $section)
    {
        abort_unless(
            $item->is_published,
            404
        );

        return view(
            'public.detail',
            compact('item', 'section')
        );
    }

    public function galeri(Request $request)
    {
        $query = Galeri::published()
            ->latest('id'); // album yang baru ditambahkan paling atas

        if ($request->filled('kategori')) {
            $query->where(
                'category',
                $request->string('kategori')
            );
        }

        return view('public.gallery', [
            'items' => $query
                ->paginate(12)
                ->withQueryString(),

            'categories' => Galeri::published()
                ->whereNotNull('category')
                ->distinct()
                ->pluck('category'),
        ]);
    }

    public function galeriShow(Galeri $galeri)
    {
        abort_unless($galeri->is_published, 404);

        return view('public.gallery-show', ['item' => $galeri]);
    }

    public function fdiKegiatan()
    {
        return view('public.fdi-activities', [
            'upcoming' => EskulKegiatan::published()->upcoming()->with('eskul')->get(),
            'past' => EskulKegiatan::published()->past()->with('eskul')->take(12)->get(),
        ]);
    }

    public function fdiKegiatanShow(EskulKegiatan $kegiatan)
    {
        abort_unless($kegiatan->is_published, 404);

        return view('public.fdi-activity-show', ['item' => $kegiatan->load('eskul')]);
    }

    public function agenda()
    {
        return view('public.agenda', [
            'items' => Agenda::published()
                ->orderByRaw('CASE WHEN start_at >= ? THEN 0 ELSE 1 END', [now()->startOfDay()->toDateTimeString()])
                ->orderByRaw('CASE WHEN start_at >= ? THEN start_at END ASC', [now()->startOfDay()->toDateTimeString()])
                ->orderByDesc('start_at')
                ->paginate(10),
        ]);
    }

    public function eskul()
    {
        return view('public.eskul', [
            'items' => Eskul::published()
                ->orderBy('name')
                ->get(),
            'fdi' => \App\Models\FdiProfil::first(),
        ]);
    }

    public function aplikasi()
    {
        return view('public.application', [
            'aplikasi' => Aplikasi::first(),
            'prayer' => Aplikasi::prayerConfig(),
        ]);
    }

    public function contact()
    {
        return view('public.contact', [
            'profil' => Profil::first(),
        ]);
    }

    public function contactStore(StoreContactRequest $request)
    {
        Pesan::create($request->validated());

        return back()->with(
            'success',
            'Pesan Anda telah kami terima. Jazakumullahu khairan.'
        );
    }
}
