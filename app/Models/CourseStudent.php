<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Course;
use App\Models\Student;

class CourseStudent extends Pivot
{
    protected $table = 'course_student';
    protected $primaryKey = 'id';
    protected $fillable = ['course_id', 'student_id'];
    public $incrementing = true;
    public $timestamps = true;

    /**
     * Get the course associated with this enrollment
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    /**
     * Get the student associated with this enrollment
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    /**
     * Scope to get recent enrollments
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Check if enrollment is recent (within 7 days)
     */
    public function isRecent()
    {
        return $this->created_at->diffInDays(now()) <= 7;
    }
}
