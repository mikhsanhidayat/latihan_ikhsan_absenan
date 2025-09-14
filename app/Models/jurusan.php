<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class jurusan extends Model
{
    protected $guarded = [];

    public function angkatan(): BelongsTo
    {
       return $this->belongsTo(angkatan::class);
    }

    public function kelas(): HasMany
    {
       return $this->hasMany(kelas::class);
    }
}
