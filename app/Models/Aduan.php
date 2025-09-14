<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aduan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'ditangani_oleh',
        'code',
        'nama_pelapor',
        'nim_pelapor',
        'saran',
        'keluhan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'metode_lapor',
        'channel_lapor',
        'detail_solusi',
        'is_anonim',
        'is_private',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_anonim' => 'boolean',
        'is_private' => 'boolean',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(AduanMedia::class);
    }

    public function ditanganiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}
