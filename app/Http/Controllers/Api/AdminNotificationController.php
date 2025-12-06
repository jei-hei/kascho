<?php

// app/Http/Controllers/Api/AdminNotificationController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Student;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{

    public function broadcast(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body'  => 'required|string',
            'type'  => 'nullable|in:info,warning,action',
        ]);

        Notification::create([
            'student_id' => null,
            'title' => $request->title,
            'body'  => $request->body,
            'type'  => $request->type ?? 'info',
            'created_by' => $request->user()->id,
        ]);

        return response()->json(['status'=>'success']);
    }

  
    public function toStudent(Request $request, $studentId)
    {
        $request->validate([
            'title' => 'required|string',
            'body'  => 'required|string',
            'type'  => 'nullable|in:info,warning,action',
        ]);

        $student = Student::findOrFail($studentId);

        Notification::create([
            'student_id' => $student->id,
            'title' => $request->title,
            'body'  => $request->body,
            'type'  => $request->type ?? 'info',
            'created_by' => $request->user()->id,
        ]);

        return response()->json(['status'=>'success']);
    }
}
