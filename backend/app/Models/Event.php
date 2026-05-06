<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'church_id',
        'name',
        'description',
        'date',
        'time_start',
        'time_end',
        'location',
        'max_registrations',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'date' => 'date',
        'time_start' => 'datetime:H:i',
        'time_end' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the church that owns this event.
     */
    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    /**
     * Get all registrations for this event.
     */
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Scope to get published events.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope to get upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())
            ->where('status', 'published')
            ->orderBy('date', 'asc');
    }

    /**
     * Get count of confirmed registrations.
     */
    public function getConfirmedRegistrationsCountAttribute()
    {
        return $this->registrations()
            ->where('status', 'confirmed')
            ->count();
    }

    /**
     * Get count of pending registrations.
     */
    public function getPendingRegistrationsCountAttribute()
    {
        return $this->registrations()
            ->where('status', 'pending')
            ->count();
    }

    /**
     * Check if event is full.
     */
    public function isFull()
    {
        if (!$this->max_registrations) {
            return false;
        }
        return $this->getConfirmedRegistrationsCountAttribute() >= $this->max_registrations;
    }
}
