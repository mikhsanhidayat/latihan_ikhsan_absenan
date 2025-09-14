<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class kelas extends Model
{
    protected $guarded = [];
    public function jurusan(): BelongsTo
    {
       return $this->belongsTo(jurusan::class);
    }
    public function mahasiswa(): HasMany
    {
       return $this->hasMany(mahasiswa::class);
    }
}
