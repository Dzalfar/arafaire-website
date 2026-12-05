<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_type',
        'actor_id',
        'action',
        'subject_type',
        'subject_id',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    public static function record(string $action, ?string $subjectType = null, ?int $subjectId = null, array $meta = [], ?string $actorType = null, ?int $actorId = null): void
    {
        if ($actorType === null) {
            if (auth()->guard('admin')->check()) {
                $actorType = 'admin';
                $actorId = auth()->guard('admin')->id();
            } elseif (auth()->guard('web')->check()) {
                $actorType = 'client';
                $actorId = auth()->guard('web')->id();
            } else {
                $actorType = 'system';
            }
        }

        static::create([
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'meta' => $meta,
            'created_at' => now(),
        ]);
    }
}
