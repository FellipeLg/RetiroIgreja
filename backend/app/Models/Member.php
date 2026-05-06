<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'church_id',
        'name',
        'email',
        'phone',
        'date_joined',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'date_joined' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the church that owns this member.
     */
    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    /**
     * Scope to get members by church.
     */
    public function scopeByChurch($query, $churchId)
    {
        return $query->where('church_id', $churchId);
    }
}
