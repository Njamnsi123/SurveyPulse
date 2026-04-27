<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'survey_id',
        'question_text',
        'type',
        'is_required',
        'order'
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
    public function isChoiceType()
    {
        return in_array($this->type, ['single_choice', 'multi_choice', 'likert']);
    }

    public function isTextType()
    {
        return in_array($this->type, ['text_short', 'text_long']);
    }

    public function isRatingType()
    {
        return in_array($this->type, ['rating', 'nps']);
    }
}