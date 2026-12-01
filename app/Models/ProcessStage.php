<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProcessStage extends Model
{
    protected $fillable = [
        'name',
        'sort_order',
    ];

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}