<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'price_monthly',
        'max_events',
        'max_members',
        'max_registrations',
        'features',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'features' => 'json',
        'is_active' => 'boolean',
        'price_monthly' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all churches using this plan.
     */
    public function churches()
    {
        return $this->hasMany(Church::class);
    }

    /**
     * Get all subscriptions for this plan.
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Scope to get active plans.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
