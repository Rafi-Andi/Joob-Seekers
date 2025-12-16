<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApplicationResource;
use App\Models\AvailablePosition;
use App\Models\JobApplyPosition;
use App\Models\JobApplySociety;
use App\Models\JobVacancy;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function apply(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                "vacancy_id" => "required",
                "notes" => "string",
                "positions" => "required|array"
            ]);

            $society = $request->get('society');

            if ($society->validation->status !== 'accepted') {
                throw new Exception("Your data validator must be accepted by validator before");
            }

            $alreadyApplied = JobApplySociety::where('society_id', $society->id)
                ->where('job_vacancy_id', $validated['vacancy_id'])
                ->exists();

            if ($alreadyApplied) {
                throw new Exception("Application for a job can only be once");
            }

            $jobApplySociety = JobApplySociety::create([
                "notes" => $validated['notes'],
                "date" => now(),
                "society_id" => $society->id,
                "job_vacancy_id" => $validated['vacancy_id']
            ]);

            $positions = $validated['positions'];

            foreach ($positions as $position) {
                $jobApplyPosition = JobApplyPosition::create([
                    "date" => now(),
                    "society_id" => $society->id,
                    "job_vacancy_id" => $validated['vacancy_id'],
                    "position_id" => $position,
                    "job_apply_societies_id" => $jobApplySociety->id,
                    "status" => 'pending',
                ]);

                $availablePosition = AvailablePosition::find($position);

                if ($availablePosition->apply_capacity >= $availablePosition->capacity) {
                    throw new Exception( "Position " . $availablePosition->position . " reached the maximum apply");
                }

                $availablePosition->increment('apply_capacity');
            }

            DB::commit();

            return response()->json([
                "message" => "Applying for job successful",
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                "message" => $e->getMessage(),
            ], 500);
        }
    }

    public function getAllApply(Request $request)
    {
        $society = $request->get('society');

        $jobVacancy = JobVacancy::with([
            'category',
            'apply_positions' => function ($q) use ($society) {
                $q->where('society_id', $society->id);
            },
            'apply_positions.position',
            'apply_society'
        ])
            ->whereHas('apply_positions', function ($q) use ($society) {
                $q->where('society_id', $society->id);
            })
            ->get();

        return response()->json([
            "vacancies" => ApplicationResource::collection($jobVacancy)
        ], 200);
    }
}
