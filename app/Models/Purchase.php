<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }
}
