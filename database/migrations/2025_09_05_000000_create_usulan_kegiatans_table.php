<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('usulan_kegiatans', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->onDelete('cascade');
      $table->string('nama_kegiatan');
      $table->text('deskripsi_kegiatan');
      $table->enum('jenis_kegiatan', ['seminar', 'workshop', 'pelatihan', 'lomba', 'lainnya']);
      $table->string('tempat_kegiatan');
      $table->enum('jenis_pendanaan', ['mandiri', 'sponsor', 'hibah', 'internal']);
      $table->date('tanggal_mulai');
      $table->date('tanggal_akhir');
      $table->enum('status_kegiatan', ['draft', 'submitted', 'review', 'approved', 'rejected'])->default('draft');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('usulan_kegiatans');
  }
};
