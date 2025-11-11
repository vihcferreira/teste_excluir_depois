<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'remind_at',
        'done',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'done' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
