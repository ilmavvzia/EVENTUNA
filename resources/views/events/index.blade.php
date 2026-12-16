@extends('layouts.app')

@section('title', 'Daftar Event Ormawa - EVENTUNA')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                    Transaksi T1 &amp; T5
                </span>
                <h1 class="text-2xl font-bold text-slate-800">
                    Daftar Event Ormawa Anda
                </h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Riwayat pengajuan event, status persetujuan Super Admin, dan pembatalan event oleh Ormawa pengaju.
            </p>
        </div>

        <a href="{{ route('events.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-purple-700 text-white text-sm font-semibold rounded-xl hover:bg-purple-800 shadow-sm transition">
            <span>+</span>
            <span>Ajukan Event Baru</span>
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
            ⚠ {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="font-bold mb-1">Periksa kembali input Anda:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Informasi Status -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-amber-700">Menunggu Persetujuan</div>
            <div class="text-sm text-amber-800 mt-1">
                Event sedang diperiksa oleh Super Admin.
            </div>
        </div>

        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-emerald-700">Disetujui</div>
            <div class="text-sm text-emerald-800 mt-1">
                Event telah disetujui dan dipublikasikan.
            </div>
        </div>

        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-rose-700">Ditolak / Dibatalkan</div>
            <div class="text-sm text-rose-800 mt-1">
                Periksa alasan penolakan atau pembatalan event.
            </div>
        </div>

    </div>

    <!-- Tabel Event -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">

                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="py-3.5 px-5">Judul & Lokasi Kegiatan</th>
                        <th class="py-3.5 px-5">Kategori & SKP</th>
                        <th class="py-3.5 px-5">Tanggal Pelaksanaan</th>
                        <th class="py-3.5 px-5 text-center">Rundown</th>
                        <th class="py-3.5 px-5 text-center">Status Approval</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($events as $event)

                        <tr class="hover:bg-slate-50/70 transition">

                            <!-- Judul dan Lokasi -->
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">
                                    {{ $event->judul_event }}
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    📍 {{ $event->lokasi_atau_platform }}
                                </div>
                            </td>

                            <!-- Kategori dan SKP -->
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold text-white"
                                      style="background-color: {{ $event->kategori->warna_badge ?? '#4f46e5' }}">
                                    {{ $event->kategori->nama_kategori ?? '-' }}
                                </span>

                                <div class="text-xs text-indigo-700 font-bold mt-1">
                                    {{ $event->benefitSkp->nama_benefit ?? '-' }}
                                    (+{{ $event->benefitSkp->bobot_poin ?? 0 }} SKP)
                                </div>
                            </td>

                            <!-- Tanggal -->
                            <td class="py-4 px-5 text-slate-600">
                                <div class="font-medium text-slate-800">
                                    {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                                </div>

                                @if($event->tanggal_selesai && $event->tanggal_selesai != $event->tanggal_mulai)
                                    <div class="text-xs text-slate-400">
                                        s.d. {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}
                                    </div>
                                @endif
                            </td>

                            <!-- Rundown -->
                            <td class="py-4 px-5 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-lg">
                                    ⏱ {{ $event->rundowns->count() }} Sesi
                                </span>
                            </td>

                            <!-- Status Approval & Pembatalan -->
                            <td class="py-4 px-5 text-center">

                                @if(($event->status_publikasi ?? '') === 'cancelled')

                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        ✕ Dibatalkan Ormawa
                                    </span>

                                    <div class="text-xs text-rose-600 mt-1">
                                        Event telah dibatalkan
                                    </div>

                                @elseif($event->status_approval === 'approved')

                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ Disetujui
                                    </span>

                                    <div class="text-xs text-emerald-600 mt-1">
                                        Sudah dipublikasikan
                                    </div>

                                @elseif($event->status_approval === 'rejected')

                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        ✕ Ditolak
                                    </span>

                                @else

                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        ◷ Menunggu
                                    </span>

                                    <div class="text-xs text-amber-600 mt-1">
                                        Menunggu pemeriksaan
                                    </div>

                                @endif

                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-5 text-right space-x-1.5 whitespace-nowrap">

                                @if($event->status_approval === 'approved' && ($event->status_publikasi ?? '') !== 'cancelled')

                                    <a href="{{ route('events.public.show', $event->slug) }}"
                                       target="_blank"
                                       class="inline-block px-3 py-1.5 text-xs font-semibold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                                        Lihat Publik ↗
                                    </a>

                                @elseif($event->status_approval === 'rejected')

                                    <button type="button"
                                            onclick="document.getElementById('alasan-{{ $event->id }}').classList.toggle('hidden')"
                                            class="inline-block px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                        Lihat Alasan
                                    </button>

                                @endif

                                @if(($event->status_publikasi ?? '') === 'cancelled')

                                    <button type="button"
                                            onclick="document.getElementById('batal-info-{{ $event->id }}').classList.toggle('hidden')"
                                            class="inline-block px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                        Detail Batal
                                    </button>

                                @elseif($event->status_approval !== 'rejected')

                                    <button type="button"
                                            onclick="document.getElementById('form-batal-{{ $event->id }}').classList.toggle('hidden')"
                                            class="inline-block px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                                        Batalkan Event
                                    </button>

                                @endif

                            </td>

                        </tr>

                        <!-- Form Pembatalan Event oleh Ormawa (T5) -->
                        @if(($event->status_publikasi ?? '') !== 'cancelled' && $event->status_approval !== 'rejected')
                            <tr id="form-batal-{{ $event->id }}" class="hidden bg-rose-50/60">
                                <td colspan="6" class="px-5 py-4">
                                    <form action="{{ route('events.cancel', $event->id) }}" method="POST"
                                          class="border border-rose-200 bg-white rounded-xl p-4 flex flex-col sm:flex-row sm:items-center gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex-1">
                                            <label class="block text-xs font-bold text-rose-800 mb-1">
                                                Alasan Pembatalan Event "{{ $event->judul_event }}" (T5)
                                            </label>
                                            <input type="text"
                                                   name="alasan_pembatalan"
                                                   required
                                                   minlength="5"
                                                   maxlength="500"
                                                   placeholder="Tuliskan alasan pembatalan event (minimal 5 karakter)..."
                                                   class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500">
                                        </div>
                                        <div class="flex items-center gap-2 sm:self-end">
                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin membatalkan event yang sudah diajukan ini?')"
                                                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition">
                                                Konfirmasi Batal
                                            </button>
                                            <button type="button"
                                                    onclick="document.getElementById('form-batal-{{ $event->id }}').classList.add('hidden')"
                                                    class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                                Tutup
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif

                        <!-- Detail Pembatalan Event -->
                        @if(($event->status_publikasi ?? '') === 'cancelled')
                            <tr id="batal-info-{{ $event->id }}" class="bg-rose-50/70">
                                <td colspan="6" class="px-5 py-4">
                                    <div class="border border-rose-200 bg-white rounded-xl p-4">
                                        <div class="flex items-center gap-2 text-rose-700 font-bold text-sm mb-1.5">
                                            ⚠ Event Dibatalkan oleh Ormawa Penyelenggara
                                        </div>
                                        <p class="text-sm text-slate-700 leading-relaxed">
                                            {{ $event->alasan_pembatalan ?? 'Tidak ada catatan alasan pembatalan.' }}
                                        </p>
                                        <div class="text-xs text-slate-500 mt-2">
                                            Dibatalkan pada:
                                            {{ $event->waktu_dibatalkan
                                                ? \Carbon\Carbon::parse($event->waktu_dibatalkan)->translatedFormat('d F Y, H:i')
                                                : '-' }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        <!-- Alasan Penolakan -->
                        @if($event->status_approval === 'rejected')

                            <tr id="alasan-{{ $event->id }}" class="hidden bg-rose-50/70">
                                <td colspan="6" class="px-5 py-4">

                                    <div class="border border-rose-200 bg-white rounded-xl p-4">

                                        <div class="flex items-center gap-2 text-rose-700 font-bold text-sm mb-2">
                                            ⚠ Alasan Penolakan dari Super Admin
                                        </div>

                                        <p class="text-sm text-slate-700 leading-relaxed">
                                            {{ $event->catatan_penolakan ?? 'Belum ada catatan penolakan.' }}
                                        </p>

                                        <div class="text-xs text-slate-500 mt-3">
                                            Diputuskan pada:
                                            {{ $event->waktu_keputusan
                                                ? $event->waktu_keputusan->translatedFormat('d F Y, H:i')
                                                : '-' }}
                                        </div>

                                    </div>

                                </td>
                            </tr>

                        @endif

                    @empty

                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="text-sm">
                                    Belum ada pengajuan event dari organisasi Anda.
                                </div>

                                <div class="mt-2">
                                    <a href="{{ route('events.create') }}"
                                       class="text-xs font-semibold text-purple-700 hover:underline">
                                        + Mulai Buat Pengajuan Event Baru
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-5">
        {{ $events->links() }}
    </div>

</div>
@endsection