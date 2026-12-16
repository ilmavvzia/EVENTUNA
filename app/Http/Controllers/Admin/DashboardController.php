<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MasterKategoriEvent;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama Super Admin Kemahasiswaan dengan statistik real-time dan filter kategori.
     */
    public function index(Request $request)
    {
        $selectedKategori = $request->input('kategori_id');
        $categories = MasterKategoriEvent::orderBy('nama_kategori')->get();

        $ormawaQuery = User::whereHas('userRole', fn ($q) => $q->where('name', 'ormawa'));

        // 1. Statistik Organisasi Mahasiswa
        $totalOrmawa     = (clone $ormawaQuery)->count();
        $verifiedOrmawa  = (clone $ormawaQuery)->where('status_akun', 'verified')->count();
        $pendingOrmawa   = (clone $ormawaQuery)->where('status_akun', 'pending')->count();
        $rejectedOrmawa  = (clone $ormawaQuery)->where('status_akun', 'rejected')->count();

        // 2. Statistik Pengajuan & Publikasi Event (termasuk rekapan event dibatalkan)
        $totalEvents     = Event::count();
        $pendingEvents   = Event::where('status_approval', 'pending')->count();
        $approvedEvents  = Event::where('status_approval', 'approved')->count();
        $rejectedEvents  = Event::where('status_approval', 'rejected')->count();
        $cancelledEvents = Event::where('status_publikasi', 'cancelled')->count();
        $publishedEvents = Event::where('status_publikasi', 'published')
            ->where('status_approval', 'approved')
            ->count();

        // 3. Antrean Event Menunggu Persetujuan (Pending) dengan filter kategori_id
        $pendingQueue = Event::with(['user.fakultas', 'kategori'])
            ->where('status_approval', 'pending')
            ->when(filled($selectedKategori), function ($query) use ($selectedKategori) {
                $query->where('kategori_id', $selectedKategori);
            })
            ->latest()
            ->take(5)
            ->get();

        // 4. Rekapan Seluruh Pengajuan Event Terbaru (termasuk yang dibatalkan Ormawa)
        $recentEvents = Event::with(['user.fakultas', 'kategori', 'benefitSkp'])
            ->when(filled($selectedKategori), function ($query) use ($selectedKategori) {
                $query->where('kategori_id', $selectedKategori);
            })
            ->latest()
            ->take(10)
            ->get();

        // 5. Ormawa Terbaru yang Terdaftar di Sistem
        $recentOrmawas = (clone $ormawaQuery)
            ->with(['fakultas', 'jenisOrmawa'])
            ->withCount('events')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrmawa',
            'verifiedOrmawa',
            'pendingOrmawa',
            'rejectedOrmawa',
            'totalEvents',
            'pendingEvents',
            'approvedEvents',
            'rejectedEvents',
            'cancelledEvents',
            'publishedEvents',
            'pendingQueue',
            'recentEvents',
            'recentOrmawas',
            'categories',
            'selectedKategori'
        ));
    }
}