@extends('layouts.app')

@section('title', 'Laporan Statistik Event')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                    Query Builder Report
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Laporan Statistik Pendaftar & Kehadiran</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Rekapitulasi jumlah pendaftar aktif, peserta hadir, tidak hadir, serta pembatalan per kegiatan.</p>
        </div>

        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <select name="kategori_id"
                    class="px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Kategori Event</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                Filter
            </button>
            @if (request()->filled('kategori_id'))
                <a href="{{ route('admin.laporan.index') }}"
                   class="px-3 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-indigo-600">Total Pendaftar Aktif</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $ringkasan->pendaftar_aktif ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Mahasiswa berstatus terdaftar</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-emerald-600">Peserta Hadir</div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $ringkasan->peserta_hadir ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Tercatat hadir pada presensi</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Tidak / Belum Hadir</div>
            <div class="text-3xl font-extrabold text-amber-600 mt-2">{{ $ringkasan->peserta_tidak_hadir ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Belum melakukan presensi</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-rose-600">Pendaftaran Dibatalkan</div>
            <div class="text-3xl font-extrabold text-rose-600 mt-2">{{ $ringkasan->pendaftar_batal ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Kuota telah dikembalikan</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Rekapitulasi Kehadiran & Pembatalan per Event</h2>
            <span class="text-xs text-slate-500">Total: {{ $laporanEvent->count() }} Event</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold text-center w-12">No</th>
                        <th class="py-3.5 px-4 font-semibold">Judul Event & Penyelenggara</th>
                        <th class="py-3.5 px-4 font-semibold">Kategori</th>
                        <th class="py-3.5 px-4 font-semibold">Tanggal</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Pendaftar Aktif</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Hadir</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Tidak Hadir</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Dibatalkan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($laporanEvent as $index => $row)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 text-center text-slate-500 font-medium">{{ $index + 1 }}</td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-900">{{ $row->judul_event }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $row->nama_ormawa ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $row->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-600 font-medium">
                                {{ \Carbon\Carbon::parse($row->tanggal_mulai)->translatedFormat('d F Y') }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700">
                                    {{ $row->total_pendaftar }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700">
                                    {{ $row->total_hadir }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700">
                                    {{ $row->total_tidak_hadir }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700">
                                    {{ $row->total_dibatalkan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 px-4 text-center text-slate-400">
                                <p class="font-semibold text-slate-700 text-sm">Belum ada data statistik event.</p>
                                <p class="text-xs text-slate-500 mt-1">Data laporan akan terisi otomatis setelah event dan pendaftaran berjalan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection