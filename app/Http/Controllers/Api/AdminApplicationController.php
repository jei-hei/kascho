<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class AdminApplicationController extends Controller
{
    public function index()
    {
        $apps = Application::with(["student", "scholarship"])
            ->orderByDesc("id")
            ->get()
            ->map(function ($a) {
                return [
                    "id" => $a->id,
                    "student_name" => optional($a->student)->full_name ?? "Unknown",
                    "student_username" => $a->student_username
                        ?? optional($a->student)->username
                        ?? "—",
                    "scholarship_name" => optional($a->scholarship)->name ?? "Unknown",
                    "status" => ucfirst($a->status),
                ];
            });

        return response()->json($apps);
    }

    public function approve($id)
    {
        $app = Application::findOrFail($id);

        if ($app->status !== "pending") {
            return response()->json([
                "message" => "Application already processed."
            ], 409);
        }

        DB::transaction(function () use ($app) {
            $app->status = "approved";
            $app->save();

            AuditLog::create([
                'user_id'     => auth()->id(),
                'action'      => 'approve_application',
                'target_id'   => $app->id,
                'target_type' => Application::class,
            ]);
        });

        return response()->json([
            "message" => "Approved.",
            "application" => $app
        ]);
    }

    public function reject($id)
    {
        $app = Application::findOrFail($id);

        if ($app->status !== "pending") {
            return response()->json([
                "message" => "Application already processed."
            ], 409);
        }

        DB::transaction(function () use ($app) {
            $app->status = "rejected";
            $app->save();

            AuditLog::create([
                'user_id'     => auth()->id(),
                'action'      => 'reject_application',
                'target_id'   => $app->id,
                'target_type' => Application::class,
            ]);
        });

        return response()->json([
            "message" => "Rejected.",
            "application" => $app
        ]);
    }
}
