<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Student;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    public function index(Request $request)
    {
        $student = $request->user();

        $notifs = Notification::whereNull('student_id')
            ->orWhere('student_id', $student->id)
            ->orderByDesc('id')
            ->get();

        return response()->json($notifs);
    }


   public function unreadCount(Request $request)
{
    $student = $request->user();

    $count = Notification::where(function ($q) use ($student) {
            $q->whereNull('student_id')
              ->orWhere('student_id', $student->id);
        })
        ->whereNull('read_at')
        ->count();

    return response()->json(['count' => $count]);
}

    public function markRead($id, Request $request)
    {
        $student = $request->user();

        $notif = Notification::where('id', $id)
            ->where(function ($q) use ($student) {
                $q->whereNull('student_id')
                  ->orWhere('student_id', $student->id);
            })
            ->firstOrFail();

        $notif->update(['read_at' => now()]);

        return response()->json(['status' => 'success']);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string',
            'body'     => 'required|string',
            'type'     => 'required|string',
            'username' => 'nullable|string',
        ]);

        $studentId = null;


        if ($request->filled('username')) {
            $student = Student::where('username', $request->username)->first();

            if (!$student) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Student username not found'
                ], 404);
            }

            $studentId = $student->id;
        }

        $notif = Notification::create([
            'student_id' => $studentId,
            'title'      => $request->title,
            'body'       => $request->body,
            'type'       => $request->type,
            'created_by' => auth()->id() ?? 0,      
        ]);

        return response()->json([
            'status' => 'success',
            'notification' => $notif
        ]);
    }
}
