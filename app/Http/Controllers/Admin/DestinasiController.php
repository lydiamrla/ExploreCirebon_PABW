<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DestinasiController extends Controller
{
    public function index(Request $request)
{
    $kategori = $request->query('kategori');
    // Tambahkan 'ulasan' ke dalam withCount dan withAvg agar lebih efisien
    $query = Destinasi::with(['ulasan.user'])
        ->withAvg('ulasan', 'rating')
        ->withCount('ulasan'); 

    if ($kategori) {
        $query->where('kategori', 'LIKE', $kategori);
    }

    $destinasi = $query->get()->map(function ($d) {
        return [
            'id' => $d->id,
            'nama' => $d->nama,
            'lokasi' => $d->lokasi,
            'gambar' => $d->gambar,
            'kategori' => $d->kategori,
            'deskripsi' => $d->deskripsi, // Tambahkan deskripsi agar muncul di Flutter
            'latitude' => $d->latitude,
            'longitude' => $d->longitude,
            'harga' => $d->harga,
            'jamOprasional' => $d->jamOprasional,
            'rata_rating' => round($d->ulasan_avg_rating ?? 0, 1), // Gunakan hasil withAvg
            'totalUlasan' => $d->ulasan_count,
            'ulasan' => $d->ulasan->map(function($u) {
                return [
                    'id' => $u->id,
                    'rating' => $u->rating,
                    'komentar' => $u->komentar,
                    'name' => $u->user->name ?? 'Anonim',
                    'avatar' => $u->user->avatar ?? null,
                ];
            }), 
        ];
    });

    if ($request->wantsJson() || $request->is('api/*')) {
        return response()->json([
            'status' => 'success',
            'data' => $destinasi
        ]);
    }

    return Inertia::render('destinasi', [
        'destinasi' => $destinasi
    ]);
}

    public function show($id, Request $request)
    {
        try {
            $destinasi = Destinasi::with(['ulasan.user'])
                ->withAvg('ulasan', 'rating')
                ->withCount('ulasan')
                ->findOrFail($id);

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'id' => $destinasi->id,
                        'nama' => $destinasi->nama,
                        'lokasi' => $destinasi->lokasi,
                        'telepon' => $destinasi->kontak,
                        'gambar' => $destinasi->gambar,
                        'kategori' => $destinasi->kategori,
                        'deskripsi' => $destinasi->deskripsi,
                        'latitude' => $destinasi->latitude,
                        'longitude' => $destinasi->longitude,
                        'harga' => $destinasi->harga,
                        'jamOprasional' => $destinasi->jamOprasional,
                        'rata_rating' => round($destinasi->ulasan_avg_rating ?? 0, 1),
                        'totalUlasan' => $destinasi->ulasan_count,
                        'ulasan' => $destinasi->ulasan->map(fn($u) => [
                            'id' => $u->id,
                            'komentar' => $u->komentar,
                            'rating' => $u->rating,
                            'name' => $u->user->name ?? 'Anonim',
                            'avatar' => $u->user->avatar,
                        ]),
                    ]
                ]);
            }
            $destinasi = Destinasi::with(['ulasan.user'])->get();

            return Inertia::render('detail_destinasi', [
                'destinasi' => [
                    ...$destinasi->toArray(),
                    'rata_rating' => round($destinasi->ulasan_avg_rating ?? 0, 1),
                    'totalUlasan' => $destinasi->ulasan_count,
                ],
                'ulasan' => $destinasi->ulasan->map(fn($u) => [
                    'id' => $u->id,
                    'komentar' => $u->komentar,
                    'rating' => $u->rating,
                    'created_at' => $u->created_at->format('Y-m-d H:i'),
                    'name' => $u->user->name ?? 'Tidak Diketahui',
                    'avatar' => $u->user->avatar ?? null,
                ]),
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }
    }

    public function dashboard()
    {
        $destinasi = Destinasi::all();
        return Inertia::render('admin/destinasipage', [
            'stats' => [
                'total_destinasi' => $destinasi->count(),
                'total_ulasan' => $destinasi->sum(fn($d) => $d->ulasan->count()),
                'average_rating' => round($destinasi->avg(fn($d) => $d->ulasan->avg('rating')), 2),
                'total_users' => \App\Models\User::count(),
            ],
            'destinasi' => $destinasi
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:Budaya,Religi,Kuliner',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $data = $request->all();
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('destinasi', 'public');
        }

        Destinasi::create($data);
        return redirect()->back()->with('success', 'Destinasi berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $destinasi = Destinasi::findOrFail($id);
        $destinasi->update($request->all());
        return redirect()->back()->with('success', 'Destinasi berhasil diperbarui');
    }
    

    public function destroy($id)
    {
        $destinasi = Destinasi::findOrFail($id);
        $destinasi->delete();
        return redirect()->back()->with('success', 'Destinasi berhasil dihapus');
    }
}