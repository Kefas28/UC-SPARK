<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionResult extends Model
{
    use HasFactory;

      protected $table = 'question_result';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
    * Relasi ke Result
    */
    public function result()
    {
    return $this->belongsTo(Result::class);
    }

    /**
    * Relasi ke Question
    */
    public function question()
    {
    return $this->belongsTo(Question::class);
    }

    /**
    * Relasi ke Option
    */
    public function option()
    {
    return $this->belongsTo(Option::class);
    }
}
