<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function myApplications(Request $request)
    {
        $apps = Application::with("scholarship")
            ->where("student_id", $request->user()->id)
            ->get()
            ->map(function ($a) {
                return [
                    "id" => $a->id,
                    "scholarship_id" => $a->scholarship_id,
                    "name" => $a->scholarship?->name,  
                    "status" => $a->status,
                    "created_at" => $a->created_at,
                ];
            });

        return response()->json($apps);
    }

    public function apply(Request $request)
    {
        $request->validate([
            "scholarship_id" => "required|exists:scholarships,id"
        ]);

        $student = $request->user();

        $existing = Application::where("student_id", $student->id)
            ->where("scholarship_id", $request->scholarship_id)
            ->first();

        if ($existing) {
            return response()->json(["message" => "Already applied"], 409);
        }

        $app = Application::create([
            "scholarship_id"   => $request->scholarship_id,
            "student_id"       => $student->id,
            "student_username" => $student->username,
            "status"           => "pending"
        ]);

        return response()->json($app);
    }

    public function remove(Request $request, $id)
    {
        $app = Application::where("id", $id)
            ->where("student_id", $request->user()->id)
            ->firstOrFail();

        $app->delete();

        return response()->json(["status" => "success"]);
    }
}
