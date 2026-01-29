<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('peminjamans', function (Blueprint $table) {
        // Mengubah kolom status agar bisa menerima kata 'menunggu' 
        // dan tidak lagi menyebabkan error "Data truncated"
        $table->string('status')->default('menunggu')->change();
    });
}

public function down()
{
    Schema::table('peminjamans', function (Blueprint $table) {
        // Kembalikan ke pengaturan awal jika migrasi di-rollback
        $table->string('status')->default('dipinjam')->change();
    });
}
};
