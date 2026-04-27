<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'response_id',
        'question_id',
        'answer_text',
        'value',
        'rating_value',
    ];

    protected $casts = [
        'value' => 'array', // FIXED
           'rating_value' => 'integer',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function response()
    {
        return $this->belongsTo(Responses::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}