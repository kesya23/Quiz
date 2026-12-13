<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | Struktur sama persis dengan database/sql/quiz_pengeringan_gabah.sql.
 | Setiap tabel dicek dengan hasTable() sehingga aman dijalankan
 | walaupun tabel sudah dibuat lebih dulu lewat phpMyAdmin.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tb_pelanggan')) {
            Schema::create('tb_pelanggan', function (Blueprint $table) {
                $table->integer('pel_id', true);
                $table->string('pel_nama', 100);
                $table->text('pel_alamat');
                $table->string('pel_hp', 30);
            });
        }

        if (! Schema::hasTable('tb_layanan')) {
            Schema::create('tb_layanan', function (Blueprint $table) {
                $table->integer('lay_id', true);
                $table->string('lay_jenis', 100);
                $table->integer('lay_harga');
            });
        }

        if (! Schema::hasTable('tb_users')) {
            Schema::create('tb_users', function (Blueprint $table) {
                $table->integer('user_id', true);
                $table->string('user_name', 50)->unique();
                $table->string('user_password', 256);
                $table->string('user_namalengkap', 100);
                $table->tinyInteger('user_aktif')->default(1);
            });
        }

        if (! Schema::hasTable('tb_transaksi')) {
            Schema::create('tb_transaksi', function (Blueprint $table) {
                $table->integer('trans_id', true);
                $table->integer('trans_id_pelanggan');
                $table->integer('trans_id_layanan');
                $table->date('trans_tgl_masuk');
                $table->date('trans_tgl_selesai');
                $table->integer('trans_berat');
                $table->integer('trans_total');

                $table->foreign('trans_id_pelanggan')->references('pel_id')->on('tb_pelanggan')
                    ->cascadeOnUpdate()->restrictOnDelete();
                $table->foreign('trans_id_layanan')->references('lay_id')->on('tb_layanan')
                    ->cascadeOnUpdate()->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
        Schema::dropIfExists('tb_users');
        Schema::dropIfExists('tb_layanan');
        Schema::dropIfExists('tb_pelanggan');
    }
};
