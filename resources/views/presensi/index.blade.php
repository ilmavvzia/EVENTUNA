@extends('layouts.app')

@section('title', 'Presensi Peserta Event')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-bold text-slate-800">Presensi Kehadiran Peserta</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Kelola daftar peserta terdaftar dan kehadiran beserta waktu hadir.</p>
        </div>
        <a href="{{ route('events.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">
            <span>&larr;</span>
            <span>Kembali ke Event Saya</span>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2">
            <span class="text-emerald-600 font-bold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class"mb-5 p-4 rounded-xl bg-rose-50 border-rose-200 text-rose-800 text-sm font-medium">
            <ul class="list_disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="py-3.5 px-5 w-12 text-center">No</th>
                        <th class="py-3.5 px-5">Nama Peserta</th>
                        <th class="py-3.5 px-5">Kegiatan</th>
                        <th class="py-3.5 px-5 text-center">Status Kehadiran</th>
                        <th class="py-3.5 px-5 text-center">Waktu Hadir</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($registrations as $index => $reg)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 text-center text-slate-500 font-medium">
                                {{ $registrations->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $reg->user->name ?? 'Mahasiswa' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $reg->user->email ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-semibold text-slate-800">{{ $reg->event->judul_event ?? '-' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    📅 {{ $reg->event?->tanggal_mulai ? \Carbon\Carbon::parse($reg->event->tanggal_mulai)->format('d M Y') : '-' }}
                                </div>
                            </td>
                            <td class="py-4 px-5 text-center">
                                @if ($reg->status_kehadiran === 'hadir')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Hadir
                                    </span>
                                @elseif ($reg->status_kehadiran === 'tidak_hadir')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Tidak Hadir
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Belum Hadir
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-center text-xs text-slate-600">
                                @if ($reg->waktu_hadir)
                                    <span class="px-2.5 py-1 bg-purple-50 text-purple-700 font-semibold rounded-lg">
                                        ⏱ {{ $reg->waktu_hadir->format('d M Y, H:i') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right">
                                <form action="{{ route('presensi.update', $reg->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_kehadiran"
                                            class="px-3 py-1.5 border border-slate-300 rounded-xl text-xs font-medium text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="hadir" @selected($reg->status_kehadiran === 'hadir')>Hadir</option>
                                        <option value="tidak_hadir" @selected($reg->status_kehadiran === 'tidak_hadir')>Tidak Hadir</option>
                                        <option value="belum_hadir" @selected($reg->status_kehadiran === 'belum_hadir')>Belum Hadir</option>
                                    </select>
                                    <button type="submit"
                                            class="px-3.5 py-1.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="text-sm font-medium text-slate-600">Belum ada peserta yang terdaftar pada event Anda.</div>
                                <div class="text-xs text-slate-400 mt-1">Data peserta akan muncul otomatis setelah mahasiswa mendaftar event.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($registrations->hasPages())
        <div class="mt-5">
            {{ $registrations->links() }}
        </div>
    @endif
</div>
@endsection
            