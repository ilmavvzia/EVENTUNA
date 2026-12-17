@extends('layouts.app')

@section('title', 'Dashboard Ormawa - EVENTUNA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                Portal Organisasi Mahasiswa
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 mt-1">
                Dashboard {{ $user->name ?? 'Ormawa' }}
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">
                {{ $user->fakultas->nama_fakultas ?? 'Universitas Airlangga' }}
                @if(!empty($user->jenisOrmawa?->nama_jenis))
                    &bull; {{ $user->jenisOrmawa->nama_jenis }}
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(Route::has('events.create'))
                <a href="{{ route('events.create') }}"
                   class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    + Ajukan Event Baru
                </a>
            @endif
            <a href="{{ route('home') }}"
               class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl transition">
                Katalog Publik &rarr;
            </a>
        </div>
    </div>

    <!-- Statistik Ringkasan Event Ormawa -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Diajukan</p>
            <h3 class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalDiajukan ?? 0 }}</h3>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu Persetujuan</p>
            <h3 class="text-3xl font-extrabold text-amber-600 mt-2">{{ $menungguPersetujuan ?? 0 }}</h3>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Disetujui</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $disetujui ?? 0 }}</h3>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ditolak</p>
            <h3 class="text-3xl font-extrabold text-rose-600 mt-2">{{ $ditolak ?? 0 }}</h3>
        </div>
    </div>

    <!-- Daftar Event Milik Ormawa -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Event Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Daftar pengajuan event dari {{ $user->name ?? 'Ormawa' }}.
                </p>
            </div>

            @if(isset($categories) && $categories->isNotEmpty())
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <select name="kategori_id"
                            onchange="this.form.submit()"
                            class="px-3 py-1.5 text-xs font-medium border border-slate-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $kategori)
                            <option value="{{ $kategori->id }}" {{ (string) ($selectedKategori ?? request('kategori_id')) === (string) $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="py-3.5 px-5">Judul Event</th>
                        <th class="py-3.5 px-5">Kategori</th>
                        <th class="py-3.5 px-5">Tanggal Pelaksanaan</th>
                        <th class="py-3.5 px-5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse(($myEvents ?? collect()) as $ev)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $ev->judul_event }}</div>
                                @if(!empty($ev->benefitSkp?->nama_benefit))
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        Benefit SKP: {{ $ev->benefitSkp->nama_benefit }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold text-white"
                                      style="background-color: {{ $ev->kategori->warna_badge ?? '#6366f1' }}">
                                    {{ $ev->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-xs font-medium text-slate-600 whitespace-nowrap">
                                {{ $ev->tanggal_mulai ? \Carbon\Carbon::parse($ev->tanggal_mulai)->locale('id')->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                @if(($ev->status_publikasi ?? '') === 'cancelled')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        Dibatalkan
                                    </span>
                                @elseif($ev->status_approval === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui
                                    </span>
                                @elseif($ev->status_approval === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Menunggu Review
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-5 text-center text-sm text-slate-400">
                                Belum ada event yang diajukan untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection