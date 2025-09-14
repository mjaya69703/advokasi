<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AduanMedia extends Model
{
    use SoftDeletes;

    protected $table = 'aduans_media';

    protected $fillable = [
        'aduan_id',
        'media',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function aduan(): BelongsTo
    {
        return $this->belongsTo(Aduan::class);
    }
}
