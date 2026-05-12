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
        'value'        => 'array',
        'rating_value' => 'integer',
    ];

    public function response()
    {
        return $this->belongsTo(Responses::class, 'response_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}