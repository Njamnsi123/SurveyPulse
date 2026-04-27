<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Survey extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'created_by',
        'status',
        'start_date',
        'end_date',
        'max_responses',
        'is_anonymous',
        'total_responses',
        'completed_responses',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_anonymous' => 'boolean',
        'structure' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function responses()
    {
        return $this->hasMany(Responses::class);
    }

    public function targets()
    {
        return $this->hasMany(SurveyTarget::class);
    }

    public function dailyStats()
    {
        return $this->hasMany(SurveyDailyStat::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isClosed()
    {
        return $this->status === 'closed';
    }

    public function completionRate()
    {
        if ($this->total_responses == 0) {
            return 0;
        }

        return round(($this->completed_responses / $this->total_responses) * 100);
    }
}