<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Destinasi;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    /**
     * Menampilkan daftar ulasan untuk Web Admin
     */
    public function dashboard()
    {
        $ulasans = Ulasan::with(['user', 'destinasi'])->latest()->get();
        $destinasi = Destinasi::all();

        return Inertia::render('admin/ulasanpage', [
            'stats' => [
                'total_destinasi' => $destinasi->count(),
                'total_ulasan' => Ulasan::count(),
                'average_rating' => round(Ulasan::avg('rating'), 2),
                'total_users' => User::count(),
            ],
            'ulasan' => $ulasans,
        ]);
    }

    /**
     * Menyimpan ulasan (Satu fungsi untuk Flutter & Web)
     */
  public function store(Request $request)
{
    try {
        $request->validate([
            'destinasi_id' => 'required', // Hapus exists sementara untuk tes
            'komentar' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        if (!auth()->check()) {
            return response()->json(['message' => 'Token tidak valid atau expired'], 401);
        }

        $ulasan = Ulasan::create([
            'destinasi_id' => $request->destinasi_id,
            'user_id' => auth()->id(),
            'komentar' => $request->komentar,
            'rating' => $request->rating,
        ]);

        return response()->json([
            'success' => true,
            'data' => $ulasan->load('user') 
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage() // Ini akan memberitahu Anda error aslinya
        ], 500);
    }
}

    /**
     * Update Ulasan
     */
    public function update(Request $request, Ulasan $ulasan)
    {
        if ($ulasan->user_id !== Auth::id()) {
            abort(403, 'Tidak boleh edit ulasan orang lain');
        }

        $request->validate([
            'komentar' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['komentar', 'rating']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('ulasan', 'public');
        }

        $ulasan->update($data);

        return back()->with('success', 'Ulasan berhasil diupdate');
    }

    /**
     * Hapus Ulasan
     */
    public function destroy(Ulasan $ulasan)
    {
        if ($ulasan->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus');
    }
}