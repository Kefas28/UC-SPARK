<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function questionResults()
    {
    return $this->hasMany(QuestionResult::class);
    }

    public function periode()
    {
    return $this->belongsTo(Periode::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function result()
    {
        return $this->belongsTo(Result::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function questionOptions()
    {
        return $this->hasMany(Option::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
