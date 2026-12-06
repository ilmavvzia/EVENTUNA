<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events') && !Schema::hasColumn('events', 'kuota')) {
            Schema::table('events', function (Blueprint $table) {
                $table->unsignedInteger('kuota')->default(100)->after('status_[ublikasi');
            });
        }
        if (!Schema::hasTable('registrations')) {
            Schema::create('registrations', function (Blueprint $table) {
                $table->table();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->enum('status_pendaftaran', ['terdaftar', 'dibatalkan'])->default('terdaftar');
                $table->enum('status_kehadiran', ['belum_hadir', 'hadir', 'tidak_hadir'])->default('belum_hadir');
                $table->timestamp('waktu_hadir')->nullable();
                $table->text('alasan_pembatalan')->nullable();
                $table->timestamp('waktu_dibatalkan')->nullable();
                $table->timestamp();
            });
        } else {
            Schema::table('registrations', function (Blueprint $table) {
                if (!Schema::hasColumn('registrations', 'status_pendaftaran')) {
                    $table->enum('status_pendaftaran', ['terdaftar', 'dibatalkan'])->default('terdaftar');
                }
                if (!Schema::hasColumn('registrations', 'status_kehadiran')) {
                    $table->enum('status_kehadiran', ['belum_hadir', 'hadir', 'tidak_hadir'])->default('belum_hadir');
                }
                if (!Schema::hasColumn('registrations', 'waktu_hadir')) {
                    $table->timestamp('waktu_hadir')->nullable();
                }
                if (!Schema::hasColumn('registrations', 'alasan_pembatalan')) {
                    $table->text('alasan_pembatalan')->nullable();
                }
                if (!Schema::hasColumn('registrations', 'waktu_dibatalkan')) {
                    $table->timestamp('waktu_dibatalkan')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');

        if (Schema::hasTable('events') && Schema::hasColumn('events', 'kuota')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('kuota');
            });
        }
    }
};