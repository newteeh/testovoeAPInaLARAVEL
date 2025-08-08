<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'description', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getStatusTextAttribute()
    {
        return $this->status ? 'Выполнено' : 'В ожидании';
    }
}
