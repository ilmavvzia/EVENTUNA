<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EVENTUNA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Selamat datang, {{ $user->name ?? 'Administrator' }}
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-800 text-white hover:bg-slate-700 transition">
                    Keluar
                </button>
            </form>
        </div>

        <!-- Rekapan Seluruh Pengajuan Event Terbaru (Termasuk Dibatalkan) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rekapan Seluruh Event Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Menampilkan seluruh pengajuan event termasuk yang dibatalkan Ormawa ({{ $cancelledEvents ?? 0 }} dibatalkan dari {{ $totalEvents ?? 0 }} total event).
                    </p>
                </div>

                @if(isset($categories) && $categories->isNotEmpty())
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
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
                            <th class="py-3.5 px-5">Judul &amp; Penyelenggara</th>
                            <th class="py-3.5 px-5">Kategori</th>
                            <th class="py-3.5 px-5">Tanggal Pelaksanaan</th>
                            <th class="py-3.5 px-5 text-center">Status Event</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentEvents as $ev)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-5">
                                    <div class="font-bold text-slate-900">{{ $ev->judul_event }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $ev->user->name ?? 'Ormawa' }} &bull; {{ $ev->user->fakultas->kode_fakultas ?? 'UNAIR' }}
                                    </div>
                                    @if(($ev->status_publikasi ?? '') === 'cancelled' && !empty($ev->alasan_pembatalan))
                                        <div class="mt-1.5 px-2.5 py-1.5 bg-rose-50 border border-rose-200 rounded-lg text-xs text-rose-700">
                                            <strong>Alasan Batal:</strong> {{ $ev->alasan_pembatalan }}
                                            @if(!empty($ev->waktu_dibatalkan))
                                                <span class="text-rose-500">({{ \Carbon\Carbon::parse($ev->waktu_dibatalkan)->locale('id')->translatedFormat('d M Y H:i') }})</span>
                                            @endif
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
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            Dibatalkan Ormawa
                                        </span>
                                    @elseif($ev->status_approval === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Disetujui
                                        </span>
                                    @elseif($ev->status_approval === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu Review
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-5 text-center text-sm text-slate-400">
                                    Belum ada data event untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>