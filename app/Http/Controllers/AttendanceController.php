<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $events = Event::where('user_id', Auth::id())->get();

        $registrations = Registration::with(['user', 'event'])
            ->whereHas('event', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->where('status_pendaftaran', 'terdaftar')
            ->latest()
            ->paginate(10);

        return view('presensi.index', compact('registrations', 'events'));
    }

    public function update(AttendanceRequest $request, int $id)
    {
        $registration = Registration::whereHas('event', function ($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        $status = $request->validated()['status_kehadiran'];

        $registration->update([
            'status_kehadiran' => $status,
            'waktu_hadir'      => $status === 'hadir' ? now() : null,
        ]);

        return back()->with('success', 'Status kehadiran peserta berhasil diperbarui.');
    }
};