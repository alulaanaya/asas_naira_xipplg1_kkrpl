<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guru extends Model
{
    // Nama tabel di database
    protected $table = 'tbl_guru';

    // Primary key custom VARCHAR non-auto-increment
    protected $primaryKey = 'id_guru';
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

    // Relasi N:1 ke model User (foreign key di tbl_guru: id_user -> user.id_user)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi N:1 ke model Mapel (foreign key di tbl_guru: id_mapel -> tbl_mapel.id_mapel)
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class, 'id_mapel', 'id_mapel');
    }
}