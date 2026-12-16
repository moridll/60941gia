<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskType extends Model
{
    use HasFactory;

    /**
     * У справочника нет полей timestamps.
     */
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    /**
     * Задачи данного типа.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
