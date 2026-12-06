@extends('layouts.app')

@section('title', 'Riwayat & Pembatalan Pendaftaran')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-bold text-slate-800">Riwayat & Pembatalan Pendaftaran Event</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Kelola riwayat pendaftaran event Anda.</p>
        </div>
        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <span>Jelajahi Event Lain</span>
            <span>&rarr;</span>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2">
            <span class="text-emerald-600 font-bold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
            <ul class="list-disc list-inside space-y-1">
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
                        <th class="py-3.5 px-5">Judul & Lokasi Event</th>
                        <th class="py-3.5 px-5">Tanggal Pelaksanaan</th>
                        <th class="py-3.5 px-5 text-center">Status Pendaftaran</th>
                        <th class="py-3.5 px-5 text-center">Kehadiran</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($registrations as $reg)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $reg->event->judul_event ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">📍 {{ $reg->event->lokasi_atau_platform ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-5 text-slate-700 font-medium text-xs">
                                {{ $reg->event?->tanggal_mulai ? \Carbon\Carbon::parse($reg->event->tanggal_mulai)->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="py-4 px-5 text-center">
                                @if ($reg->status_pendaftaran === 'terdaftar')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Terdaftar
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600">
                                    {{ ucwords(str_replace('_', ' ', $reg->status_kehadiran)) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                @if ($reg->status_pendaftaran === 'terdaftar' && $reg->status_kehadiran !== 'hadir')
                                    <form action="{{ route('pembatalan.cancel', $reg->id) }}" method="POST"
                                          class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text"
                                               name="alasan_pembatalan"
                                               placeholder="Alasan batal (min. 10 huruf)..."
                                               required
                                               class="w-full sm:w-56 px-3 py-1.5 border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-rose-500">
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin membatalkan pendaftaran event ini? Kuota event akan dikembalikan.')"
                                                class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition shrink-0">
                                            Batalkan
                                        </button>
                                    </form>
                                @elseif ($reg->status_pendaftaran === 'dibatalkan')
                                    <div class="text-xs text-rose-700 bg-rose-50 border border-rose-100 rounded-xl px-3 py-2 inline-block text-left">
                                        <div class="font-semibold">Dibatalkan: {{ $reg->waktu_dibatalkan?->format('d M Y H:i') }}</div>
                                        <div class="text-rose-600 mt-0.5">Alasan: {{ $reg->alasan_pembatalan }}</div>
                                    </div>
                                @else
                                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-xl">
                                        Sudah Hadir
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="text-sm font-medium text-slate-600">Anda belum memiliki riwayat pendaftaran event.</div>
                                <div class="mt-2">
                                    <a href="{{ route('home') }}" class="text-xs font-semibold text-purple-700 hover:underline">
                                        Cari & Daftar Event Kampus Sekarang &rarr;
                                    </a>
                                </div>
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