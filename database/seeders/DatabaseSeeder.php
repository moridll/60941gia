<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Label;
use App\Models\Project;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\TaskType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Демо-данные для проверки работы приложения.
     */
    public function run(): void
    {
        // Пользователи (Scrum-команда)
        $anna = User::firstOrCreate(['email' => 'anna@example.com'], [
            'name' => 'Anna (Product Owner)',
            'password' => bcrypt('password'),
            'role' => 'product_owner',
        ]);
        $petya = User::firstOrCreate(['email' => 'petya@example.com'], [
            'name' => 'Petya (Scrum Master)',
            'password' => bcrypt('password'),
            'role' => 'scrum_master',
        ]);
        $ivan = User::firstOrCreate(['email' => 'ivan@example.com'], [
            'name' => 'Ivan (Developer)',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Чистим данные предметной области (дети раньше родителей)
        Comment::query()->delete();
        DB::table('task_labels')->delete();
        Task::query()->delete();
        Sprint::query()->delete();
        Project::query()->delete();
        Label::query()->delete();
        TaskType::query()->delete();
        TaskStatus::query()->delete();

        // Справочники
        $statuses = [];
        foreach ([['Backlog', 1], ['To Do', 2], ['In Progress', 3], ['Review', 4], ['Done', 5]] as [$name, $position]) {
            $statuses[$name] = TaskStatus::create(['name' => $name, 'position' => $position]);
        }

        $types = [];
        foreach (['Bug', 'Feature', 'Task'] as $name) {
            $types[$name] = TaskType::create(['name' => $name]);
        }

        $labels = [];
        foreach ([
            ['frontend', '#4285f4'],
            ['backend', '#34a853'],
            ['urgent', '#ea4335'],
            ['design', '#fbbc04'],
        ] as [$name, $color]) {
            $labels[$name] = Label::create(['name' => $name, 'color' => $color]);
        }

        // Проекты
        $mobile = Project::create([
            'name' => 'Mobile App',
            'description' => 'Мобильное приложение компании (iOS/Android)',
            'owner_id' => $anna->id,
        ]);
        $website = Project::create([
            'name' => 'Website Redesign',
            'description' => 'Переработка корпоративного сайта',
            'owner_id' => $anna->id,
        ]);

        // Спринты
        $sprint1 = Sprint::create([
            'project_id' => $mobile->id,
            'name' => 'Sprint 1',
            'start_date' => now()->startOfWeek(),
            'end_date' => now()->startOfWeek()->addDays(13),
            'status' => 'active',
        ]);
        $sprint2 = Sprint::create([
            'project_id' => $mobile->id,
            'name' => 'Sprint 2',
            'start_date' => now()->startOfWeek()->addDays(14),
            'end_date' => now()->startOfWeek()->addDays(27),
            'status' => 'planned',
        ]);
        $sprint3 = Sprint::create([
            'project_id' => $website->id,
            'name' => 'Redesign Sprint 1',
            'start_date' => now()->startOfWeek(),
            'end_date' => now()->startOfWeek()->addDays(13),
            'status' => 'active',
        ]);

        // Задачи
        $t1 = Task::create([
            'project_id' => $mobile->id,
            'sprint_id' => $sprint1->id,
            'status_id' => $statuses['In Progress']->id,
            'type_id' => $types['Bug']->id,
            'assignee_id' => $ivan->id,
            'creator_id' => $petya->id,
            'title' => 'Фикс: не работает логин',
            'description' => 'После смены пароля пользователь не может войти в систему.',
            'priority' => 3,
            'story_points' => 5,
            'due_date' => now()->addDays(2),
        ]);

        $t2 = Task::create([
            'project_id' => $mobile->id,
            'sprint_id' => $sprint1->id,
            'status_id' => $statuses['To Do']->id,
            'type_id' => $types['Feature']->id,
            'assignee_id' => $ivan->id,
            'creator_id' => $anna->id,
            'title' => 'Реализовать push-уведомления',
            'description' => 'Уведомления о новых заказах и статусе доставки.',
            'priority' => 2,
            'story_points' => 8,
        ]);

        $t3 = Task::create([
            'project_id' => $mobile->id,
            'sprint_id' => $sprint1->id,
            'status_id' => $statuses['Done']->id,
            'type_id' => $types['Task']->id,
            'assignee_id' => $petya->id,
            'creator_id' => $anna->id,
            'title' => 'Дизайн главного экрана',
            'priority' => 2,
            'story_points' => 3,
        ]);

        // Задача в бэклоге (без спринта)
        Task::create([
            'project_id' => $mobile->id,
            'sprint_id' => null,
            'status_id' => $statuses['Backlog']->id,
            'type_id' => $types['Task']->id,
            'assignee_id' => null,
            'creator_id' => $petya->id,
            'title' => 'Рефакторинг сервиса аутентификации',
            'priority' => 1,
            'story_points' => 2,
        ]);

        Task::create([
            'project_id' => $mobile->id,
            'sprint_id' => $sprint2->id,
            'status_id' => $statuses['To Do']->id,
            'type_id' => $types['Feature']->id,
            'assignee_id' => $ivan->id,
            'creator_id' => $anna->id,
            'title' => 'Добавить тёмную тему',
            'priority' => 2,
            'story_points' => 5,
        ]);

        $t6 = Task::create([
            'project_id' => $website->id,
            'sprint_id' => $sprint3->id,
            'status_id' => $statuses['In Progress']->id,
            'type_id' => $types['Feature']->id,
            'assignee_id' => $petya->id,
            'creator_id' => $anna->id,
            'title' => 'Макет главной страницы',
            'priority' => 3,
            'story_points' => 5,
        ]);

        Task::create([
            'project_id' => $website->id,
            'sprint_id' => $sprint3->id,
            'status_id' => $statuses['To Do']->id,
            'type_id' => $types['Task']->id,
            'assignee_id' => null,
            'creator_id' => $anna->id,
            'title' => 'Форма обратной связи',
            'priority' => 2,
            'story_points' => 3,
        ]);

        // Ещё задачи (всего не менее 15 — для постраничного вывода)
        $extraTitles = [
            'Настроить CI/CD',
            'Добавить юнит-тесты',
            'Оптимизировать запросы к БД',
            'Обновить зависимости',
            'Добавить логирование ошибок',
            'Настроить мониторинг',
            'Доработать форму регистрации',
            'Исправить валидацию email',
            'Добавить страницу 404',
            'Оптимизировать изображения',
            'Настроить кэширование',
            'Добавить sitemap.xml',
            'Перевести интерфейс на английский',
        ];

        $statusList = collect($statuses)->values();
        $typeList = collect($types)->values();

        foreach ($extraTitles as $i => $title) {
            if ($i % 3 === 0) {
                // Проект Website Redesign
                $project = $website;
                $sprint = $i % 2 === 0 ? $sprint3 : null;
            } else {
                // Проект Mobile App
                $project = $mobile;
                $sprint = $i % 3 === 1 ? $sprint1 : $sprint2;
            }

            Task::create([
                'project_id' => $project->id,
                'sprint_id' => $sprint?->id,
                'status_id' => $statusList[$i % $statusList->count()]->id,
                'type_id' => $typeList[$i % $typeList->count()]->id,
                'assignee_id' => [$ivan->id, $petya->id, null][$i % 3],
                'creator_id' => $anna->id,
                'title' => $title,
                'description' => 'Задача для демонстрации постраничного вывода.',
                'priority' => ($i % 4) + 1,
                'story_points' => [1, 2, 3, 5][$i % 4],
            ]);
        }

        // Метки (многие-ко-многим)
        $t1->labels()->sync([$labels['frontend']->id, $labels['urgent']->id]);
        $t2->labels()->sync([$labels['backend']->id]);
        $t3->labels()->sync([$labels['design']->id]);
        $t6->labels()->sync([$labels['design']->id, $labels['frontend']->id]);

        // Комментарии
        $t1->comments()->create([
            'user_id' => $petya->id,
            'body' => 'Воспроизвёл баг на Android 15. Прошу в спринт.',
        ]);
        $t1->comments()->create([
            'user_id' => $ivan->id,
            'body' => 'Исправил в ветке fix/login, жду ревью.',
        ]);
        $t3->comments()->create([
            'user_id' => $anna->id,
            'body' => 'Отличная работа! Утверждаю макет.',
        ]);
        $t6->comments()->create([
            'user_id' => $anna->id,
            'body' => 'Секцию hero сделать крупнее, остальное ок.',
        ]);
    }
}
