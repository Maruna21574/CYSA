<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['department_id', 'user_id', 'assigned_by', 'available_from', 'due_at'])]
class CourseAssignment extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'available_from' => 'datetime',
            'due_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Assignments that currently give the employee access (directly or through a department).
     *
     * @param  Builder<CourseAssignment>  $query
     */
    public function scopeActiveFor(Builder $query, User $employee): void
    {
        $query->where(fn (Builder $query) => $query
            ->where('user_id', $employee->id)
            ->orWhereIn('department_id', $employee->departments()->select('departments.id')))
            ->where(fn (Builder $query) => $query->whereNull('available_from')->orWhere('available_from', '<=', now()));
    }
}
