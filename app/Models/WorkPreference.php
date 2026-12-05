<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkPreference extends Model
{
    use HasFactory;

    protected $table = 'work_preferences';

    protected $fillable = [
        'name',
        'sort_order',
    ];

    public static function orderedList()
    {
        return static::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'name', 'sort_order']);
    }
}
