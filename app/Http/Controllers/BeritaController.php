<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\KategoriBerita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('kategori')
            ->where('status', 'published')
            ->whereNotNull('tanggal_terbit')
            ->where('tanggal_terbit', '<=', now());

        // Pencarian
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%");

            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {

            $query->whereHas('kategori', function ($q) use ($request) {

                $q->where('slug', $request->kategori);

            });
        }

        $berita = $query
            ->latest('tanggal_terbit')
            ->paginate(9)
            ->withQueryString();

        $kategori = KategoriBerita::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view(
            'berita.index',
            compact(
                'berita',
                'kategori'
            )
        );
    }


    public function show($slug)
    {
        $berita = Berita::with('kategori')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Tambah jumlah views
        $berita->increment('views');

        return view(
            'berita.show',
            compact('berita')
        );
    }
}
