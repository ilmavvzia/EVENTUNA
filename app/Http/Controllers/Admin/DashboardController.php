<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MasterKategoriEvent;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Super Admin Kemahasiswaan.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! $user->isAdmin()) {
            return redirect()->route('dashboard');
        }

        $selectedKategori = $request->input('kategori_id');
        $categories       = MasterKategoriEvent::orderBy('nama_kategori')->get();

        // ID role 'ormawa' (jika ada)
        $ormawaRoleId = Role::where('name', 'ormawa')->value('id');

        $ormawaQuery = User::query()
            ->when($ormawaRoleId, function ($q) use ($ormawaRoleId) {
                $q->where('role_id', $ormawaRoleId);
            }, function ($q) {
                $q->whereHas('userRole', function ($sub) {
                    $sub->where('name', 'ormawa');
                });
            });

        // Statistik Ormawa
        $totalOrmawa    = (clone $ormawaQuery)->count();
        $pendingOrmawa  = (clone $ormawaQuery)->where('status_akun', 'pending')->count();
        $verifiedOrmawa = (clone $ormawaQuery)->where('status_akun', 'verified')->count();
        $rejectedOrmawa = (clone $ormawaQuery)->where('status_akun', 'rejected')->count();

        // Statistik Event
        $totalEvents     = Event::count();
        $pendingEvents   = Event::where('status_approval', 'pending')->count();
        $publishedEvents = Event::where('status_approval', 'approved')
            ->where(function ($q) {
                $q->whereNull('status_publikasi')
                  ->orWhere('status_publikasi', '!=', 'cancelled');
            })
            ->count();
        $cancelledEvents = Event::where('status_publikasi', 'cancelled')->count();

        // Antrean approval event terbaru (mendukung filter kategori_id)
        $pendingQueue = Event::with(['user.fakultas', 'kategori'])
            ->where('status_approval', 'pending')
            ->when(filled($selectedKategori), function ($query) use ($selectedKategori) {
                $query->where('kategori_id', $selectedKategori);
            })
            ->latest()
            ->take(5)
            ->get();

        // Rekapan seluruh event terbaru (termasuk yang dibatalkan Ormawa)
        $recentEvents = Event::with(['user.fakultas', 'kategori'])
            ->when(filled($selectedKategori), function ($query) use ($selectedKategori) {
                $query->where('kategori_id', $selectedKategori);
            })
            ->latest()
            ->take(10)
            ->get();

        // Ormawa terbaru
        $recentOrmawas = (clone $ormawaQuery)
            ->with(['fakultas'])
            ->withCount('events')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'user',
            'categories',
            'selectedKategori',
            'totalOrmawa',
            'pendingOrmawa',
            'verifiedOrmawa',
            'rejectedOrmawa',
            'totalEvents',
            'pendingEvents',
            'publishedEvents',
            'cancelledEvents',
            'pendingQueue',
            'recentEvents',
            'recentOrmawas'
        ));
    }
}