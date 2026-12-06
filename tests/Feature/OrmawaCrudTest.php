<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OrmawaCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function getAdminUser(): User
    {
        return User::whereHas('userRole', fn ($q) => $q->where('name', 'admin'))->firstOrFail();
    }

    protected function getOrmawaUser(): User
    {
        return User::whereHas('userRole', fn ($q) => $q->where('name', 'ormawa'))->firstOrFail();
    }

    /**
     * 1. Test Katalog Publik (Guest)
     */
    public function test_guest_can_access_homepage_catalog(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Temukan Seminar, Lomba, & Pelatihan Kampus Terbaru', false);
    }

    /**
     * 2. Test Dashboard Super Admin
     */
    public function test_admin_dashboard_displays_real_statistics(): void
    {
        $response = $this->actingAs($this->getAdminUser())->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Statistik Sistem');
        $response->assertSee('Antrean Approval Event');
    }

    /**
     * 3. Test Dashboard Pengurus Ormawa
     */
    public function test_ormawa_dashboard_displays_dynamic_event_data(): void
    {
        $response = $this->actingAs($this->getOrmawaUser())->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Pengurus Ormawa');
    }

    /**
     * 4. Test Halaman Kelola & Tambah Ormawa (Admin)
     */
    public function test_admin_can_view_ormawa_index_and_create(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get('/admin/ormawa');
        $response->assertStatus(200);
        $response->assertSee('Direktori Organisasi Mahasiswa');

        $responseCreate = $this->actingAs($admin)->get('/admin/ormawa/create');
        $responseCreate->assertStatus(200);
    }

    /**
     * 5. Test Antrean Approval Event (Admin)
     */
    public function test_admin_can_view_approval_queue(): void
    {
        $response = $this->actingAs($this->getAdminUser())->get('/admin/approval');
        $response->assertStatus(200);
        $response->assertSee('Approval Pengajuan Event Mahasiswa');
    }

    /**
     * 6. Test Proses Setujui Event (T2 - Approve)
     */
    public function test_admin_can_approve_event(): void
    {
        $event = Event::first();
        if (! $event) {
            $this->markTestSkipped('Tidak ada event di database');
        }

        $response = $this->actingAs($this->getAdminUser())
            ->post("/admin/approval/{$event->id}/approve");

        $response->assertRedirect('/admin/approval');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'id'              => $event->id,
            'status_approval' => 'approved',
        ]);
    }

    /**
     * 7. Test Proses Tolak Event dengan Catatan (T2 - Reject)
     */
    public function test_admin_can_reject_event(): void
    {
        $event = Event::first();
        if (! $event) {
            $this->markTestSkipped('Tidak ada event di database');
        }

        $response = $this->actingAs($this->getAdminUser())
            ->post("/admin/approval/{$event->id}/reject", [
                'catatan_penolakan' => 'Proposal perlu revisi pada jadwal sesi 2.',
            ]);

        $response->assertRedirect('/admin/approval');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'id'                => $event->id,
            'status_approval'   => 'rejected',
            'catatan_penolakan' => 'Proposal perlu revisi pada jadwal sesi 2.',
        ]);
    }
}