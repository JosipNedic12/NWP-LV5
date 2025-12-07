<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Nastavnik: lista svojih radova
    public function index()
    {
        $tasks = Auth::user()->tasksAsTeacher;

        return view('tasks.index', compact('tasks'));
    }

    // Nastavnik: forma za novi rad
    public function create()
    {
        return view('tasks.create');
    }

    // Nastavnik: spremanje rada
    public function store(Request $request)
    {
        $request->validate([
            'title_hr' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_hr' => 'required|string',
            'description_en' => 'required|string',
            'study_type' => 'required|in:strucni,preddiplomski,diplomski',
        ]);

        Task::create([
            'teacher_id' => Auth::id(),
            'title_hr' => $request->title_hr,
            'title_en' => $request->title_en,
            'description_hr' => $request->description_hr,
            'description_en' => $request->description_en,
            'study_type' => $request->study_type,
        ]);

        return redirect()->route('tasks.index')->with('status', 'Rad je dodan.');
    }

    // Nastavnik: prijave na njegov rad
    public function applications(Task $task)
    {
        $this->authorizeTask($task);

        $applications = $task->applications()->with('student')->get();

        return view('tasks.applications', compact('task', 'applications'));
    }

    // Student: popis radova
    public function studentIndex()
    {
        $tasks = Task::with('teacher')->get();

        return view('student.tasks.index', compact('tasks'));
    }

    // Student: prijava na rad
    public function apply(Task $task)
    {
        $student = Auth::user();

        if ($student->role !== 'student') {
            abort(403);
        }

        Application::firstOrCreate([
            'task_id' => $task->id,
            'student_id' => $student->id,
        ]);

        return redirect()->route('student.tasks.index')->with('status', 'Prijava je zabilježena.');
    }

    protected function authorizeTask(Task $task)
    {
        if ($task->teacher_id !== Auth::id()) {
            abort(403, 'Možete uređivati samo svoje radove.');
        }
    }
}
