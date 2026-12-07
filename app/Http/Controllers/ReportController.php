<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $laporanEvent = DB::table('events')
            ->leftJoin('master_kategori_event', 'events.kategori_id', '=', 'master_kategori_event.id')
            ->leftJoin('users as penyelenggara', 'events.user_id', '=', 'penyelenggara.id')
            ->leftJoin('registrations', 'events.id', '=', 'registrations.event_id')
            ->select(
                'events.id',
                'events.judul_event',
                'events.tanggal_mulai',
                'master_kategori_event.nama_kategori',
                'penyelenggara.name as nama_ormawa',
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'terdaftar' THEN 1 END) as total_pendaftar"),
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'dibatalkan' THEN 1 END) as total_dibatalkan"),
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'terdaftar' AND registrations.status_kehadiran = 'hadir' THEN 1 END) as total_hadir"),
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'terdaftar' AND registrations.status_kehadiran != 'hadir' THEN 1 END) as total_tidak_hadir")
            )
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('events.kategori_id', $request->kategori_id);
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

        $kategoriList = DB::table('master_kategori_event')->get();

        $ringkasan = DB::table('registrations')
            ->select(
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'terdaftar' THEN 1 END) as pendaftar_aktif"),
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'dibatalkan' THEN 1 END) as pendaftar_batal"),
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'terdaftar' AND status_kehadiran = 'hadir' THEN 1 END) as peserta_hadir"),
                DB::raw("COUNT(CASE WHEN registrations.status_pendaftaran = 'terdaftar' AND status_kehadiran != 'hadir' THEN 1 END) as peserta_tidak_hadir")
            )
            ->first();

        return view('laporan.index', compact('laporanEvent', 'kategoriList', 'ringkasan'));
    }
};