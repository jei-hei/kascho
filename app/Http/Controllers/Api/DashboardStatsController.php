<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardStatsController extends Controller
{

    public function totals()
    {
        $scholarships = Scholarship::count();


        $applicants = Application::count();

        $slots = Scholarship::sum("slots");

        $approved = Application::whereRaw("LOWER(status) = ?", ["approved"])->count();

        return response()->json([
            "scholarships" => $scholarships,
            "applicants"   => $applicants,
            "slots"        => $slots,
            "approved"     => $approved,
        ]);
    }


    public function applicantsPerScholarship()
    {
        $rows = Scholarship::leftJoin("applications", "scholarships.id", "=", "applications.scholarship_id")
            ->select("scholarships.name", DB::raw("COUNT(applications.id) as total"))
            ->groupBy("scholarships.id", "scholarships.name")
            ->orderBy("scholarships.name")
            ->get();

        return response()->json([
            "labels" => $rows->pluck("name"),
            "counts" => $rows->pluck("total"),
        ]);
    }

    public function statusDistribution()
    {
        $approved = Application::whereRaw("LOWER(status) = ?", ["approved"])->count();
        $pending  = Application::whereRaw("LOWER(status) = ?", ["pending"])->count();
        $rejected = Application::whereRaw("LOWER(status) = ?", ["rejected"])->count();

        return response()->json([
            "approved" => $approved,
            "pending"  => $pending,
            "rejected" => $rejected,
        ]);
    }
}
