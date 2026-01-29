<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // --- POV SISWA ---

    // Menampilkan buku yang tersedia
    public function index()
    {
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('siswa.pinjam', compact('bukus'));
    }

    // Menampilkan koleksi yang sedang dipinjam/menunggu
    public function koleksiSaya()
    {
        $pinjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->get();
        return view('siswa.koleksi', compact('pinjamans'));
    }

    // Siswa mengirim permintaan pinjam (Status: Menunggu)
    public function store($id)
    {
        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $id,
            'tanggal_pinjam' => now(),
            'status' => 'menunggu' 
        ]);

        return redirect()->route('pinjam.koleksi')->with('success', 'Permintaan terkirim! Silakan hubungi Admin untuk ACC.');
    }

    // --- POV ADMIN ---

    // Admin melihat semua daftar permintaan pinjaman
    public function adminIndex()
    {
        $transaksis = Peminjaman::with(['user', 'buku'])->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    // Admin menyetujui pinjaman (Status: Dipinjam & Stok Berkurang)
    public function accPinjaman($id)
{
    $pinjaman = Peminjaman::findOrFail($id);
    
    // 1. Ubah status jadi dipinjam
    $pinjaman->update(['status' => 'dipinjam']);

    // 2. Kurangi stok buku secara otomatis
    $pinjaman->buku->decrement('stok'); 

    // 3. Kirim notifikasi sukses ke layar Admin
    return back()->with('success', 'Berhasil! Pinjaman telah disetujui dan stok buku "' . $pinjaman->buku->judul . '" otomatis berkurang.');
}

    // Proses pengembalian buku
    public function kembalikan($id)
    {
        $pinjaman = Peminjaman::findOrFail($id);
        $pinjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan'
        ]);

        $pinjaman->buku->increment('stok'); // Stok bertambah lagi
        return back()->with('success', 'Buku telah dikembalikan.');
    }
}