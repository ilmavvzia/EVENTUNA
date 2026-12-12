<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $eventId = $request->input('event_id');

        $events = Event::whereIn('status_publikasi', ['published', 'closed'])
            ->orderByDesc('tanggal_mulai')
            ->get();

        $feedbacks = Feedback::with('event')
            ->when($eventId, function ($query) use ($eventId) {
                return $query->where('event_id', $eventId);
            })
            ->latest()
            ->get();

        return view('feedback.index', compact('events', 'feedbacks', 'eventId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id'      => [
                'required', 
                Rule::exists('events', 'id')->where(function ($query) {
                    $query->whereIn('status_publikasi', ['published', 'closed']);
                }),
            ],
            'nama_pengirim' => 'required|string|max:100',
            'nim'           => 'required|string|max:20',
            'rating'        => 'required|integer|min:1|max:5',
            'komentar'      => 'required|string|min:3|max:1000',
        ], [
            'event_id.required'         => 'Pilih kegiatan terlebih dahulu.',
            'nama_pengirim.required'    => 'Nama wajib diisi.',
            'nim.required'              => 'NIM wajib diisi.',
            'rating.required'           => 'Rating wajib dipilih.',
            'komentar.required'         => 'Komentar tidak boleh kosong.',
            'komentar.min'              => 'Komentar minimal 3 karakter.',
        ]);

        Feedback::create($validated);

        return redirect()->route('feedback.index')
            ->with('success', 'Feedback Anda berhasil dikirim.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->route('feedback.index')->with('success', 'Feedback berhasil dihapus.');
    }
}