<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    /**
     * Menampilkan daftar pengajuan event untuk ditinjau oleh Admin.
     */
    public function index(Request $request)
    {
        $query = Event::with([
            'user.fakultas',
            'kategori',
            'benefitSkp',
            'approver'
        ]);

        // Filter status approval atau status publikasi (termasuk dibatalkan Ormawa)
        $status = $request->query('status');
        if ($request->filled('status')) {
            if ($status === 'cancelled') {
                $query->where('status_publikasi', 'cancelled');
            } elseif (in_array($status, ['pending', 'approved', 'rejected'])) {
                $query->where('status_approval', $status);
            }
        }

        // Pencarian berdasarkan judul event atau nama Ormawa
        if ($request->filled('search')) {
            $search = $request->query('search');

            $query->where(function ($q) use ($search) {
                $q->where('judul_event', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $events = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Menghitung jumlah event berdasarkan status
        $countPending   = Event::where('status_approval', 'pending')->count();
        $countApproved  = Event::where('status_approval', 'approved')->count();
        $countRejected  = Event::where('status_approval', 'rejected')->count();
        $countCancelled = Event::where('status_publikasi', 'cancelled')->count();
        $countAll       = Event::count();

        return view('admin.approval.index', compact(
            'events',
            'countPending',
            'countApproved',
            'countRejected',
            'countCancelled',
            'countAll'
        ));
    }

    /**
     * Menampilkan detail pengajuan event.
     */
    public function show(string $id)
    {
        $event = Event::with([
            'user.fakultas',
            'user.jenisOrmawa',
            'kategori',
            'benefitSkp',
            'approver'
        ])->findOrFail($id);

        return view('admin.approval.show', compact('event'));
    }

    /**
     * Memproses persetujuan pengajuan event.
     */
    public function approve(Request $request, string $id)
    {
        $event = Event::findOrFail($id);

        // Memastikan event masih menunggu keputusan
        if ($event->status_approval !== 'pending') {
            return back()->with(
                'error',
                'Event ini sudah mendapatkan keputusan sebelumnya.'
            );
        }

        // Mengambil ID admin yang sedang login
        $adminId = $request->user()->id;

        $event->update([
            'status_approval' => 'approved',
            'status_publikasi' => 'published',
            'approved_by' => $adminId,
            'catatan_penolakan' => null,
            'waktu_keputusan' => now(),
        ]);

        return redirect()
            ->route('admin.approval.index')
            ->with(
                'success',
                'Event "' . $event->judul_event .
                '" berhasil disetujui dan dipublikasikan ke portal EVENTUNA!'
            );
    }

    /**
     * Memproses penolakan pengajuan event.
     */
    public function reject(Request $request, string $id)
    {
        // Validasi alasan penolakan
        $request->validate([
            'catatan_penolakan' => 'required|string|min:5|max:1000',
        ], [
            'catatan_penolakan.required' => 'Wajib menyertakan alasan penolakan.',
            'catatan_penolakan.min' => 'Alasan penolakan minimal 5 karakter.',
            'catatan_penolakan.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $event = Event::findOrFail($id);

        // Memastikan event masih menunggu keputusan
        if ($event->status_approval !== 'pending') {
            return back()->with(
                'error',
                'Event ini sudah mendapatkan keputusan sebelumnya.'
            );
        }

        // Mengambil ID admin yang sedang login
        $adminId = $request->user()->id;

        $event->update([
            'status_approval' => 'rejected',
            'status_publikasi' => 'draft',
            'approved_by' => $adminId,
            'catatan_penolakan' => $request->catatan_penolakan,
            'waktu_keputusan' => now(),
        ]);

        return redirect()
            ->route('admin.approval.index')
            ->with(
                'success',
                'Pengajuan event "' . $event->judul_event .
                '" berhasil ditolak. Alasan penolakan telah tersimpan.'
            );
    }
}