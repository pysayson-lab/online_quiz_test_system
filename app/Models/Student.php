<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'studentID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'email',
        'student_number',
        'enrolled_date',
    ];

    protected $casts = [
        'enrolled_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all submissions for this student.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'student_id', 'studentID');
    }
}
