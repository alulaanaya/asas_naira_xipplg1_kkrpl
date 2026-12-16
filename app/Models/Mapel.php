<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapel extends Model
{
    // Nama tabel dan primary key VARCHAR non-auto-increment
    protected $table = 'tbl_mapel';
    protected $primaryKey = 'id_mapel';
    public $incrementing = false;
    protected $keyType = 'string';

    // Aktifkan/nonaktifkan sesuai kolom timestamps di tbl_mapel
    // public $timestamps = false;

    protected $fillable = [
        'id_mapel',
        'nama_mapel',
        'id_user',
    ];

    // Relasi N:1 -> banyak mapel milik satu user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi 1:N -> satu mapel diampu banyak guru
    public function gurus(): HasMany
    {
        return $this->hasMany(Guru::class, 'id_mapel', 'id_mapel');
    }
}