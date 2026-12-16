<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $eventId = $request->input('event_id');

        $events = Event::with('user')
            ->where('status_approval', 'approved')
            ->whereIn('status_publikasi', ['published', 'closed'])
            ->orderByDesc('tanggal_mulai')
            ->get();

        $feedbacks = Feedback::with('event.user')
            ->when($eventId, function ($query) use ($eventId) {
                return $query->where('event_id', $event->id ?? $eventId);
            })
            ->latest()
            ->get();

        return view('feedback.index', compact('events', 'feedbacks', 'eventId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => [
                'required',
                Rule::exists('events', 'id')->where(function ($query) {
                    $query->where('status_approval', 'approved')
                        ->whereIn('status_publikasi', ['published', 'closed']);
                }),
            ],
            'nama_pengirim' => 'nullable|string|max:100',
            'nim' => 'nullable|string|max:20',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:3|max:1000',
        ], [
            'event_id.required' => 'Pilih kegiatan terlebih dahulu.',
            'event_id.exists' => 'Kegiatan tidak valid atau belum dipublikasikan.',
            'rating.required' => 'Rating wajib dipilih.',
            'komentar.required' => 'Ulasan atau komentar tidak boleh kosong.',
            'komentar.min' => 'Ulasan minimal 3 karakter.',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'event_id' => $validated['event_id'],
            'nama_pengirim' => filled($validated['nama_pengirim'] ?? null)
                ? trim($validated['nama_pengirim'])
                : 'Peserta Mahasiswa',
            'nim' => filled($validated['nim'] ?? null)
                ? trim($validated['nim'])
                : null,
            'rating' => $validated['rating'],
            'komentar' => trim($validated['komentar']),
        ]);

        $redirectTo = $request->input('redirect_to');
        if ($redirectTo === 'event_detail') {
            return redirect()
                ->to(url()->previous() . '#ulasan-event')
                ->with('success', 'Terima kasih! Ulasan Anda untuk penyelenggara event berhasil dikirim.');
        }

        return redirect()
            ->route('feedback.index')
            ->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}