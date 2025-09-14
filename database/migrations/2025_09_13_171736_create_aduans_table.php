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
        Schema::create('aduans', function (Blueprint $table) {
            $table->id();
            // Relasi
            $table->foreignId('ditangani_oleh')->nullable()->constrained('users');
            $table->string('code')->unique();

            // Data Input
            $table->string('nama_pelapor')->nullable();
            $table->string('nim_pelapor')->nullable();
            $table->longText('saran')->nullable();
            $table->longText('keluhan');
            
            // Proses Eksekusi
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status', ['Pending', 'Dalam Proses', 'Selesai', 'Tertunda', 'Eskalasi Kampus'])->default('Pending');
            $table->enum('metode_lapor', ['Online', 'Offline'])->default('Online');
            $table->enum('channel_lapor', ['Whatsapp', 'Instagram', 'Discord','Website', 'Lainnya'])->default('Lainnya');
            $table->longText('detail_solusi')->nullable();
            
            // Lainnya
            $table->boolean('is_anonim')->default(true);
            $table->boolean('is_private')->default(true);
            
            // Audit
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
        
        Schema::create('aduans_media', function (Blueprint $table) {
            $table->id();
            // Relasi
            $table->foreignId('aduan_id')->constrained('aduans');
            $table->string('media')->nullable();

            // Audit
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aduans');
    }
};
