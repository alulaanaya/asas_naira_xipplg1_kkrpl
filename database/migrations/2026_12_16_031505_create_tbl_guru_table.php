<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom id_mapel (VARCHAR 11), foreign key ke tbl_mapel.id_mapel,
     * dan unique constraint pada kolom nip agar NIP tidak boleh sama.
     */
    public function up(): void
    {
        if (Schema::hasTable('tbl_guru') && Schema::hasTable('tbl_mapel')) {
            Schema::table('tbl_guru', function (Blueprint $table) {
                if (!Schema::hasColumn('tbl_guru', 'id_mapel')) {
                    $table->string('id_mapel', 11)
                        ->nullable()
                        ->index()
                        ->comment('Relasi ke tbl_mapel.id_mapel')
                        ->after('nama_guru');
                }

                // Hubungkan id_mapel ke tbl_mapel.id_mapel; set NULL jika mapel dihapus
                $table->foreign('id_mapel', 'FK_tbl_guru_tbl_mapel')
                    ->references('id_mapel')
                    ->on('tbl_mapel')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                // Pastikan nilai nip unik dan tidak boleh sama di level database
                if (Schema::hasColumn('tbl_guru', 'nip')) {
                    $table->unique('nip', 'UQ_tbl_guru_nip');
                }
            });
        }
    }

    /**
     * Menghapus foreign key id_mapel, index, dan unique constraint nip saat rollback migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('tbl_guru')) {
            Schema::table('tbl_guru', function (Blueprint $table) {
                $table->dropForeign('FK_tbl_guru_tbl_mapel');
                $table->dropIndex(['id_mapel']);
                $table->dropUnique('UQ_tbl_guru_nip');
            });
        }
    }
};