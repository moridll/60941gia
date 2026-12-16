<?php

namespace App\Http\Controllers;

use App\Models\Label;

class LabelController extends Controller
{
    /**
     * Вывод одной метки и связанных с ней задач (многие-ко-многим).
     */
    public function show(Label $label)
    {
        $label->load(['tasks.sprint', 'tasks.status']);

        return view('labels.show', compact('label'));
    }
}
