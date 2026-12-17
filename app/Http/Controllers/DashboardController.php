<?php

namespace App\Http\Controllers;

use App\Models\MasterKategoriEvent;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Organisasi Mahasiswa dengan filter kategori event.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika pengguna yang login adalah Admin, arahkan ke Dashboard Admin
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Muat relasi profil Ormawa
        $user->load(['fakultas', 'jenisOrmawa']);

        // Ambil kategori yang dipilih dari query string (?kategori_id=...)
        $selectedKategori = $request->input('kategori_id');

        // Ambil seluruh master kategori event untuk dropdown filter
        $categories = MasterKategoriEvent::orderBy('nama_kategori')->get();

        // Statistik event milik Ormawa yang bersangkutan
        $totalDiajukan       = $user->events()->count();
        $menungguPersetujuan = $user->events()->where('status_approval', 'pending')->count();
        $disetujui           = $user->events()->where('status_approval', 'approved')->count();
        $ditolak             = $user->events()->where('status_approval', 'rejected')->count();

        // Daftar event milik Ormawa ini (mendukung filter kategori_id)
        $myEvents = $user->events()
            ->with(['kategori', 'benefitSkp'])
            ->when(filled($selectedKategori), function ($query) use ($selectedKategori) {
                $query->where('kategori_id', $selectedKategori);
            })
            ->latest()
            ->take(10)
            ->get();

        // Daftar event terbaru untuk ringkasan di dashboard
        $recentEvents = $user->events()
            ->with(['kategori', 'benefitSkp'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalDiajukan',
            'menungguPersetujuan',
            'disetujui',
            'ditolak',
            'myEvents',
            'recentEvents',
            'categories',
            'selectedKategori'
        ));
    }
}