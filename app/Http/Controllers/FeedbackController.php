<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $eventId = $request->query('event_id');

        $semuaEvent = DB::table('events')
            ->select('id', 'judul_event')
            ->orderBy('judul_event')
            ->get();

        $queryFeedback = Feedback::with('event')->latest();

        if ($eventId) {
            $queryFeedback->where('event_id', $eventId);
        }

        $feedbackList = $queryFeedback->get();

        return view('feedback.index', compact('semuaEvent', 'feedbackList', 'eventId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id'      => 'required|exists:events,id',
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

        Feedback::create([
            'user_id'       => Auth::id(),
            'event_id'      => $request->event_id,
            'nama_pengirim'  => $request->nama_pengirim,
            'nim'           => $request->nim,
            'rating'        => $request->rating,
            'komentar'      => $request->komentar,
        ]);

        return redirect()->route('feedback.index', ['event_id' => $request->event_id])
            ->with('success', 'Feedback Anda berhasil dikirim.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return back()->with('success', 'Feedback berhasil dihapus.');

    }
}