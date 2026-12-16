<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CancellationController extends Controller
{
    /**
     * Membatalkan event yang diajukan oleh Ormawa yang sedang login (T5).
     */
    public function cancel(Request $request, int $id)
    {
        $validated = $request->validate([
            'alasan_pembatalan' => 'required|string|min:5|max:500',
        ], [
            'alasan_pembatalan.required' => 'Alasan pembatalan event wajib diisi.',
            'alasan_pembatalan.min' => 'Alasan pembatalan minimal 5 karakter.',
            'alasan_pembatalan.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ]);

        $event = Event::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($event->status_publikasi === 'cancelled') {
            return back()->with('error', 'Event ini sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($validated, $event) {
            $data = [
                'status_publikasi' => 'cancelled',
            ];

            if (Schema::hasColumn('events', 'alasan_pembatalan')) {
                $data['alasan_pembatalan'] = trim($validated['alasan_pembatalan']);
            }

            if (Schema::hasColumn('events', 'waktu_dibatalkan')) {
                $data['waktu_dibatalkan'] = now();
            }

            $event->update($data);
        });

        return back()->with('success', 'Event berhasil dibatalkan oleh Ormawa penyelenggara.');
    }
}