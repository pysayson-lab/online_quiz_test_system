<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $table = 'quizzes';
    protected $primaryKey = 'quiz_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'teacher_id',
        'title',
        'description',
        'time_limit',
        'availability_start',
        'availability_end',
        'status',
        'created_at',
        'published_at',
    ];

    protected $casts = [
        'availability_start' => 'datetime',
        'availability_end' => 'datetime',
        'created_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /**
     * Get the teacher who created this quiz.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /**
     * Get all questions in this quiz.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }

    /**
     * Get all submissions for this quiz.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'quiz_id');
    }
}
