<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Label extends Model
{
    use HasFactory;

    /**
     * У справочника нет полей timestamps.
     */
    public $timestamps = false;

    protected $fillable = [
        'name',
        'color',
    ];

    /**
     * Задачи, на которые повешена метка (многие-ко-многим).
     */
    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_labels')->orderBy('tasks.id');
    }
}
