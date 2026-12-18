<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin - EVENTUNA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    @php
        $pendingBadge = $pendingEvents ?? 0;
        $totalOrmawaCount = $totalOrmawa ?? 0;
        $pendingOrmawaCount = $pendingOrmawa ?? 0;
        $verifiedOrmawaCount = $verifiedOrmawa ?? 0;
        $rejectedOrmawaCount = $rejectedOrmawa ?? 0;
        $totalEventsCount = $totalEvents ?? 0;
        $publishedEventsCount = $publishedEvents ?? 0;
        $cancelledEventsCount = $cancelledEvents ?? 0;
        $pendingQueueList = $pendingQueue ?? collect();
        $recentOrmawasList = $recentOrmawas ?? collect();
        $categoriesList = $categories ?? collect();
    @endphp

    {{-- Top Navbar --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-extrabold tracking-tight text-indigo-950">
                    EVENTUNA
                </a>
                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-purple-700 text-white">
                    Panel Super Admin
                </span>
            </div>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('admin.dashboard') }}" class="text-purple-700 font-semibold border-b-2 border-purple-700 pb-5 pt-5">
                    Dashboard
                </a>
                @if (\Illuminate\Support\Facades\Route::has('admin.approval'))
                    <a href="{{ route('admin.approval') }}" class="hover:text-slate-900">Approval Event</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.ormawa.index'))
                    <a href="{{ route('admin.ormawa.index') }}" class="hover:text-slate-900">Manajemen Ormawa</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.master-data.index'))
                    <a href="{{ route('admin.master-data.index') }}" class="hover:text-slate-900">Data Master</a>
                @endif
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-slate-900 text-white hover:bg-slate-800">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8 flex-1">
        {{-- Page Title & Action Buttons --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-purple-700">Panel Super Admin</span>
                    <h1 class="text-2xl font-bold text-slate-900">Dashboard Super Admin Kemahasiswaan</h1>
                </div>
                <p class="text-sm text-slate-500 mt-0.5">
                    Pantau pengajuan kegiatan Ormawa, verifikasi akun organisasi, dan kelola publikasi event kampus.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @if (\Illuminate\Support\Facades\Route::has('admin.approval'))
                    <a href="{{ route('admin.approval') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold shadow-sm">
                        <span>Approval Event</span>
                        <span class="px-1.5 py-0.5 text-[11px] rounded-full bg-amber-400 text-slate-950 font-bold">
                            {{ $pendingBadge }}
                        </span>
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('events.index'))
                    <a href="{{ route('events.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold">
                        <span>Lihat Katalog</span>
                        <span>&rarr;</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Hero Banner --}}
        <section class="rounded-2xl bg-gradient-to-r from-indigo-950 via-purple-900 to-purple-700 text-white p-6 sm:p-8 shadow-sm">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-purple-100 mb-3">
                Sistem Manajemen Event &amp; SKP Kemahasiswaan
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">
                Selamat Datang, Administrator Kemahasiswaan! &#128075;
            </h2>
            <p class="text-sm sm:text-base text-purple-100/90 mt-2 max-w-3xl">
                Pantau pengajuan kegiatan organisasi mahasiswa Universitas Airlangga, validasi berkas legalitas SK kepengurusan, dan setujui publikasi event kampus secara real-time.
            </p>
        </section>

        {{-- Akses Cepat --}}
        <section class="space-y-3">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Akses Cepat</h3>
                <p class="text-xs text-slate-500">Pilih menu untuk mengelola sistem EVENTUNA.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.approval') ? route('admin.approval') : '#' }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3.5 hover:border-purple-300 transition">
                    <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center font-bold">&#10003;</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Approval Event</div>
                        <div class="text-xs text-slate-500">Tinjau pengajuan kegiatan</div>
                    </div>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.ormawa.index') ? route('admin.ormawa.index') : '#' }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3.5 hover:border-purple-300 transition">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold">&#128100;</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Manajemen Ormawa</div>
                        <div class="text-xs text-slate-500">Kelola data organisasi</div>
                    </div>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.master-data.index') ? route('admin.master-data.index') : '#' }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3.5 hover:border-purple-300 transition">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">&#9783;</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Data Master</div>
                        <div class="text-xs text-slate-500">Atur data sistem</div>
                    </div>
                </a>
            </div>
        </section>

        {{-- Ringkasan Statistik Sistem --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold tracking-wider uppercase text-slate-500">Ringkasan Statistik Sistem</h3>
                <span class="text-xs text-slate-400">Data real-time dari database</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-slate-200/80 rounded-xl p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Ormawa Pending</div>
                            <div class="text-3xl font-bold text-amber-600 mt-2">{{ $pendingOrmawaCount }}</div>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-sm">&#9201;</span>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Total: {{ $totalOrmawaCount }} Ormawa</span>
                        @if (\Illuminate\Support\Facades\Route::has('admin.ormawa.index'))
                            <a href="{{ route('admin.ormawa.index', ['status' => 'pending']) }}" class="text-purple-700 font-semibold hover:underline">
                                Verifikasi &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-xl p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Ormawa Aktif</div>
                            <div class="text-3xl font-bold text-emerald-600 mt-2">{{ $verifiedOrmawaCount }}</div>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">&#10003;</span>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">{{ $rejectedOrmawaCount }} Akun ditolak</span>
                        @if (\Illuminate\Support\Facades\Route::has('admin.ormawa.index'))
                            <a href="{{ route('admin.ormawa.index') }}" class="text-purple-700 font-semibold hover:underline">
                                Kelola &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-xl p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Approval Event</div>
                            <div class="text-3xl font-bold text-rose-600 mt-2">{{ $pendingBadge }}</div>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-sm">&#128203;</span>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Perlu ditinjau</span>
                        @if (\Illuminate\Support\Facades\Route::has('admin.approval'))
                            <a href="{{ route('admin.approval') }}" class="text-purple-700 font-semibold hover:underline">
                                Review &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-xl p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Event Tayang</div>
                            <div class="text-3xl font-bold text-indigo-700 mt-2">{{ $publishedEventsCount }}</div>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-700 flex items-center justify-center text-sm">&#128065;</span>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Dari {{ $totalEventsCount }} total event</span>
                        @if (\Illuminate\Support\Facades\Route::has('events.index'))
                            <a href="{{ route('events.index') }}" class="text-purple-700 font-semibold hover:underline">
                                Semua &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Secondary Quick Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-1">
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.approval') ? route('admin.approval') : '#' }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3.5 hover:border-purple-300 transition">
                    <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center">&#9711;</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Review Approval Event</div>
                        <div class="text-xs text-slate-500">Periksa dan putuskan pengajuan kegiatan Ormawa</div>
                    </div>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.ormawa.create') ? route('admin.ormawa.create') : '#' }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3.5 hover:border-purple-300 transition">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">+&#128100;</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Tambah Ormawa Baru</div>
                        <div class="text-xs text-slate-500">Daftarkan akun organisasi resmi kampus</div>
                    </div>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.master-data.index') ? route('admin.master-data.index') : '#' }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3.5 hover:border-purple-300 transition">
                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">&#128451;</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Kelola Data Master</div>
                        <div class="text-xs text-slate-500">Atur data sistem</div>
                    </div>
                </a>
            </div>
        </section>

        {{-- Antrean Approval Event Terbaru & Ormawa Terdaftar --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-white border border-slate-200/80 rounded-xl p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Antrean Approval Event Terbaru</h3>
                        <p class="text-xs text-slate-500">Event yang diajukan Ormawa dan menunggu keputusan</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <form method="GET" action="{{ route('admin.dashboard') }}">
                            <select name="kategori_id" onchange="this.form.submit()"
                                    class="border border-slate-200 rounded-lg px-3 py-1.5 text-slate-700 bg-white">
                                <option value="">Semua Kategori</option>
                                @foreach ($categoriesList as $cat)
                                    <option value="{{ $cat->id }}" @selected(($selectedKategori ?? '') == $cat->id)>
                                        {{ $cat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        @if (\Illuminate\Support\Facades\Route::has('admin.approval'))
                            <a href="{{ route('admin.approval') }}" class="text-purple-700 font-semibold hover:underline">
                                Lihat Semua ({{ $pendingBadge }}) &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                @if ($pendingQueueList->isEmpty())
                    <div class="py-10 text-center text-sm text-slate-400 border border-dashed border-slate-200 rounded-xl">
                        Tidak ada event yang menunggu persetujuan saat ini.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($pendingQueueList as $event)
                            <div class="border border-slate-200/80 rounded-xl p-4 flex items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                                            {{ $event->kategori->nama_kategori ?? 'Umum' }}
                                        </span>
                                        <span class="text-slate-400">{{ optional($event->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-sm font-bold text-slate-900">{{ $event->judul ?? $event->nama_event }}</div>
                                    <div class="text-xs text-slate-500">
                                        Diajukan oleh: {{ $event->user->name ?? '-' }}
                                        @if (!empty($event->user->fakultas->kode_fakultas))
                                            ({{ $event->user->fakultas->kode_fakultas }})
                                        @endif
                                    </div>
                                </div>
                                @if (\Illuminate\Support\Facades\Route::has('admin.approval'))
                                    <a href="{{ route('admin.approval') }}"
                                       class="px-3.5 py-1.5 rounded-lg bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold shrink-0">
                                        Tinjau &rarr;
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 bg-white border border-slate-200/80 rounded-xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Ormawa Terdaftar</h3>
                        <p class="text-xs text-slate-500">Daftar akun organisasi mahasiswa terbaru</p>
                    </div>
                    @if (\Illuminate\Support\Facades\Route::has('admin.ormawa.index'))
                        <a href="{{ route('admin.ormawa.index') }}" class="text-xs text-purple-700 font-semibold hover:underline">
                            Lihat Semua ({{ $totalOrmawaCount }}) &rarr;
                        </a>
                    @endif
                </div>

                @if ($recentOrmawasList->isEmpty())
                    <div class="py-10 text-center text-sm text-slate-400 border border-dashed border-slate-200 rounded-xl">
                        Belum ada akun Ormawa terdaftar.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($recentOrmawasList as $ormawa)
                            <div class="border border-slate-200/80 rounded-xl p-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($ormawa->name ?? 'O', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-slate-900 truncate">{{ $ormawa->name }}</div>
                                        <div class="text-xs text-slate-500 truncate">
                                            {{ $ormawa->fakultas->kode_fakultas ?? ($ormawa->fakultas->nama_fakultas ?? '-') }}
                                            &bull; {{ $ormawa->events_count ?? 0 }} Event
                                        </div>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0
                                    {{ ($ormawa->status_akun ?? '') === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($ormawa->status_akun ?? 'pending') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Rekapan Seluruh Event Terbaru --}}
        <section class="bg-white border border-slate-200/80 rounded-xl p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rekapan Seluruh Event Terbaru</h3>
                    <p class="text-xs text-slate-500">
                        Menampilkan seluruh pengajuan event termasuk yang dibatalkan Ormawa
                        ({{ $cancelledEventsCount }} dibatalkan dari {{ $totalEventsCount }} total event).
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 bg-slate-50">
                            <th class="py-3 px-4">Judul &amp; Penyelenggara</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Tanggal Pelaksanaan</th>
                            <th class="py-3 px-4">Status Event</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentEvents ?? collect() as $ev)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-900">{{ $ev->judul ?? $ev->nama_event }}</div>
                                    <div class="text-xs text-slate-500">{{ $ev->user->name ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $ev->kategori->nama_kategori ?? '-' }}</td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $ev->tanggal_mulai ?? '-' }}</td>
                                <td class="py-3 px-4 text-xs font-semibold">{{ ucfirst($ev->status_approval ?? 'pending') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">Belum ada data event untuk ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-400">
        &copy; 2026 EVENTUNA &mdash; Portal Informasi Kegiatan &amp; Manajemen SKP Mahasiswa Universitas Airlangga.
    </footer>
</body>
</html>