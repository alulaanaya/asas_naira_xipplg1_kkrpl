<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guru extends Model
{
    // Nama tabel di database
    protected $table = 'tbl_guru';

    // Primary key custom karena bukan 'id'
    protected $primaryKey = 'id_guru';

    // Primary key VARCHAR non-auto-increment
    public $incrementing = false;
    protected $keyType = 'string';

    // Nonaktifkan timestamps karena tabel tbl_guru tidak punya kolom created_at / updated_at
    public $timestamps = false;

    // Kolom yang diizinkan untuk mass assignment
    protected $fillable = [
        'id_guru',
        'nama_guru',
        'nip',
        'id_user',
        'id_mapel',
        'foto',
    ];

    // Relasi ke model User (tabel 'users' memakai primary key 'id', foreign key di tbl_guru adalah 'id_user')
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    // Relasi ke model Mapel (tabel 'tbl_mapel' memakai primary key 'id_mapel')
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class, 'id_mapel', 'id_mapel');
    }
}