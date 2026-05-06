<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Church extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'plan_id',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the plan associated with the church.
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get all users (admins/staff) for this church.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all events for this church.
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get all members for this church.
     */
    public function members()
    {
        return $this->hasMany(Member::class);
    }

    /**
     * Get the subscription for this church.
     */
    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    /**
     * Get all registrations for this church.
     */
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Scope to get active churches.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get trial churches.
     */
    public function scopeTrial($query)
    {
        return $query->where('status', 'trial');
    }
}
