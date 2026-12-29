<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;

class PesanController extends Controller
{
    public function index()
    {
        return view('admin.messages.index', [
            'items' => Pesan::latest()->paginate(20),
        ]);
    }

    public function show(Pesan $pesan)
    {
        $pesan->update([
            'is_read' => true,
        ]);

        return view(
            'admin.messages.show',
            compact('pesan')
        );
    }

    public function toggleRead(Pesan $pesan)
    {
        $pesan->update(['is_read' => ! $pesan->is_read]);

        return back()->with('success', $pesan->is_read ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.');
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();

        return redirect()
            ->route('admin.pesan.index')
            ->with('success', 'Pesan dihapus.');
    }
}
