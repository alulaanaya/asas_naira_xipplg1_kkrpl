<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapel extends Model
{
    // Ganti ke 'tbl_mapel' jika di database kamu namanya tbl_mapel
    protected $table = 'tbl_mapel';
    protected $primaryKey = 'id_mapel';

    protected $fillable = [
        'nama_mapel',
        'id_user',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function gurus(): HasMany
    {
        return $this->hasMany(Guru::class, 'id_mapel', 'id_mapel');
    }
}