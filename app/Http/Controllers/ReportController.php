<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $kategoriId = $request->input('kategori_id');
        $laporanEvent = DB::table('events')
        
            ->leftJoin('master_kategori_event', 'events.kategori_id', '=', 'master_kategori_event.id')
            ->leftJoin('users as penyelenggara', 'events.user_id', '=', 'penyelenggara.id')
            ->leftJoin('registrations', 'events.id', '=', 'registrations.event_id')
            ->leftJoin('feedbacks', 'events.id', '=', 'feedbacks.event_id')
            ->select(
                'events.id',
                'events.judul_event',
                'events.tanggal_mulai',
                'master_kategori_event.nama_kategori',
                'penyelenggara.name as nama_ormawa',
                DB::raw("COUNT(DISTINCT CASE WHEN registrations.status_pendaftaran = 'terdaftar' THEN registrations.id END) as total_pendaftar"),
                DB::raw("COUNT(DISTINCT CASE WHEN registrations.status_pendaftaran = 'dibatalkan' THEN registrations.id END) as total_dibatalkan"),
                DB::raw("COUNT(DISTINCT feedbacks.id) as total_feedback"), 
                DB::raw("ROUND(AVG(feedbacks.rating), 1) as rata_rating")
            )
            ->when($kategoriId, function ($query) use ($kategoriId) {
                return $query->where('events.kategori_id', $kategoriId);
            })
            ->groupBy(
                'events.id',
                'events.judul_event',
                'events.tanggal_mulai',
                'master_kategori_event.nama_kategori',
                'penyelenggara.name'
            )
            ->orderByDesc('events.tanggal_mulai')
            ->get();

        $kategoriList = DB::table('master_kategori_event')->orderBy('nama_kategori')->get();

        $ringkasan = (object) [
            'pendaftar_aktif'   => DB::table('registrations')->where('status_pendaftaran', 'terdaftar')->count(),
            'pendaftar_batal'  => DB::table('registrations')->where('status_pendaftaran', 'dibatalkan')->count(),
            'total_feedback'    => DB::table('feedbacks')->count(),
            'rata_rating'       => round(DB::table('feedbacks')->avg('rating') ?? 0, 1),
        ];

        return view('laporan.index', compact('laporanEvent', 'kategoriList', 'kategoriId', 'ringkasan'));
    }
}