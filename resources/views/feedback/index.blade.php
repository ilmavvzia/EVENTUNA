@extends('layouts.app')

@section('title', 'Feedback & Ulasan Kegiatan')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="pb-4 border-b border-slate-200">
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Feedback & Ulasan Kegiatan</h1>
        <p class="text-sm text-slate-500 mt-1">Bagikan kesan, saran, dan penilaian Anda pada kegiatan yang diselenggarakan.</p>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h2 class="text-base font-bold text-slate-900 mb-4">Tulis Feedback</h2>
                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="event_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Kegiatan</label>
                        <select name="event_id" id="event_id" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none">
                            <option value="">-- Pilih Event --</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id', $eventId) == $event->id ? 'selected' : '' }}>
                                    {{ $event->judul_event }} — {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                                    {{ $event->status_publikasi === 'closed' ? '(Selesai)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="nama_pengirim" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_pengirim" id="nama_pengirim" required
                            value="{{ old('nama_pengirim', Auth::user()->name ?? '') }}"
                            placeholder="Masukkan nama Anda..."
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none">
                    </div>

                    <div>
                       <label for="nim" class="block text-sm font-semibold text-slate-700 mb-1">NIM</label>
                        <input type="text" name="nim" id="nim"
                            value="{{ old('nim') }}"
                            placeholder="Contoh: 43425xxxx"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label for="rating" class="block text-sm font-semibold text-slate-700 mb-1">Penilaian (1 - 5)</label>
                        <select name="rating" id="rating" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none">
                            <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5 - Sangat Puas</option>
                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 - Puas</option>
                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 - Cukup</option>
                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 - Kurang</option>
                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 - Sangat Kurang</option>
                        </select>
                    </div>

                    <div>
                        <label for="komentar" class="block text-sm font-semibold text-slate-700 mb-1">Komentar</label>
                        <textarea name="komentar" id="komentar" rows="4" required placeholder="Tuliskan komentar Anda..."
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none">{{ old('komentar') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-purple-700 transition shadow-sm">
                        Kirim Feedback
                    </button>
                </form> 
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-sm font-semibold text-slate-700">Filter berdasarkan kegiatan:</span>
                <form method="GET" action="{{ route('feedback.index') }}" class="flex items-center gap-2">
                    <select name="event_id" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm focus:border-purple-500 focus:outline-none">
                        <option value="">Semua Kegiatan</option>
                        @foreach($events as $ev)
                            <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                                {{ $ev->judul_event }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            @forelse($feedbacks as $item)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900 text-sm">Nama: {{ $item->nama_pengirim }}</span>
                                @if($item->nim)
                                    <span class="text-xs text-slate-500">NIM: ({{ $item->nim }})</span>
                                @endif
                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700 font-semibold">
                                    Rating: {{ $item->rating }}/5
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 font-semibold mt-1">
                                Kegiatan: {{ $item->event->judul_event ?? 'Event Dihapus' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400">{{ $item->created_at->diffForHumans() }}</span>
                            @auth
                                <form action="{{ route('feedback.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus komentar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $item->komentar }}</p>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                    Belum ada feedback atau komentar untuk kegiatan ini.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
                    