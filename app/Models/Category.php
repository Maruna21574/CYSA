<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['organization_id', 'name', 'slug'])]
class Category extends Model
{
    /**
     * @return HasMany<Course, $this>
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Global categories plus those of the user's organization.
     *
     * @param  Builder<Category>  $query
     */
    public function scopeAvailableFor(Builder $query, User $user): void
    {
        $query->where(fn (Builder $query) => $query->whereNull('organization_id')->orWhere('organization_id', $user->organization_id));
    }

    /**
     * @return array<int, string>
     */
    public static function optionsFor(User $user): array
    {
        return static::availableFor($user)->orderBy('name')->pluck('name', 'id')->all();
    }
}
