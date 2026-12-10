<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancellationRequest;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CancellationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with('event')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pembatalan.index', compact('registrations'));
    }

    public function cancel(CancellationRequests $request, int $id)
    {
        $registration = Registration::with('event')
            ->where('user_id', Auth::id())
            ->where('status_pendaftaran', 'terdaftar')
            ->findOrFail($id);
        DB::transaction(function () use ($request, $registration) {
            $registration->update([
                'status_pendaftaran' => 'dibatalkan',
                'alasan_pembatalan'  => $request->validated()['alasan_pembatalan'],
                'waktu_dibatalkan'   => now(),
            ]);

            $registration->event->increment('kuota');
        
        });

        return back()->with('success', 'Pendaftaran berhasil dibatalkan dan kuota event telah dikembqalikan.');
    }   
};