<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attribute extends Model
{
    protected $fillable = ['name', 'description'];

    public function importanceQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->where('type', 'importance');
    }

    public function performanceQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->where('type', 'performance');
    }
}
