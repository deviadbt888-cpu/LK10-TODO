<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $table = "todos";
    protected $fillable = [
        'task',
        'is_done'
    ];

    /**
     * Scope a query to search tasks by a keyword.
     */
    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query, $search) {
            return $query->where('task', 'like', "%{$search}%");
        });
    }
}
