<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class mahasiswa extends Model
{
    protected $guarded = [];
    public function kelas(): BelongsTo
    {
       return $this->belongsTo(kelas::class);
    }
}
