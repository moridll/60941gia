<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'sprint_id',
        'status_id',
        'type_id',
        'assignee_id',
        'creator_id',
        'title',
        'description',
        'priority',
        'story_points',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
            'story_points' => 'decimal:1',
            'due_date' => 'date',
        ];
    }

    /**
     * Проект, которому всегда принадлежит задача.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Спринт задачи; NULL — задача в бэклоге.
     */
    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class);
    }

    /**
     * Текущий статус (колонка доски).
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(TaskStatus::class, 'status_id');
    }

    /**
     * Тип задачи.
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(TaskType::class, 'type_id');
    }

    /**
     * Исполнитель задачи.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Автор задачи.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Метки задачи (многие-ко-многим через task_labels).
     */
    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(Label::class, 'task_labels');
    }

    /**
     * Комментарии к задаче (один-ко-многим).
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
