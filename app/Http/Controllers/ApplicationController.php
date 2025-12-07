<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function accept(Application $application)
    {
        $task = $application->task;

        if ($task->teacher_id !== Auth::id()) {
            abort(403);
        }

        // Dozvoljavamo samo jednog prihvaćenog
        if ($task->applications()->where('status', 'accepted')->exists()) {
            return back()->with('status', 'Već postoji prihvaćen student za ovaj rad.');
        }

        $application->status = 'accepted';
        $application->save();

        return back()->with('status', 'Student je prihvaćen.');
    }
}
