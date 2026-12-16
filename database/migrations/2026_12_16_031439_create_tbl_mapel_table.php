<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom relasi id_mapel dan id_user (VARCHAR 11) beserta foreign key-nya pada tbl_guru.
     */
    public function up(): void
    {
        if (Schema::hasTable('tbl_guru')) {
            Schema::table('tbl_guru', function (Blueprint $table) {
                // Kolom & relasi id_mapel -> tbl_mapel.id_mapel
                if (Schema::hasTable('tbl_mapel')) {
                    if (!Schema::hasColumn('tbl_guru', 'id_mapel')) {
                        $table->string('id_mapel', 11)->nullable()->after('nama_guru');
                    }

                    $table->foreign('id_mapel', 'FK_tbl_guru_tbl_mapel')
                        ->references('id_mapel')
                        ->on('tbl_mapel')
                        ->nullOnDelete()
                        ->cascadeOnUpdate();
                }

                // Kolom & relasi id_user -> user.id_user
                if (Schema::hasTable('user')) {
                    if (!Schema::hasColumn('tbl_guru', 'id_user')) {
                        $table->string('id_user', 11)->nullable()->after('foto');
                    }

                    $table->foreign('id_user', 'FK_tbl_guru_user')
                        ->references('id_user')
                        ->on('user')
                        ->nullOnDelete()
                        ->cascadeOnUpdate();
                }
            });
        }
    }

    /**
     * Menghapus foreign key id_mapel dan id_user pada tbl_guru saat rollback migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('tbl_guru')) {
            Schema::table('tbl_guru', function (Blueprint $table) {
                $table->dropForeign('FK_tbl_guru_tbl_mapel');
                $table->dropForeign('FK_tbl_guru_user');
            });
        }
    }
};