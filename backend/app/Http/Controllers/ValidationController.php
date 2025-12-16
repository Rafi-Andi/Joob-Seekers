<?php

namespace App\Http\Controllers;

use App\Models\Validation;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $society = $request->get('society');
        $validations = Validation::with(['job_category', 'validator'])->where('society_id', $society->id)->first();

        return response()->json([
            "validations" => $validations
        ], 200,);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "work_experience" => "required|string",
            "job_category_id" => "required|exists:job_categories,id",
            "job_position" => "required|string",
            "reason_accepted" => "required|string"
        ]);

        $society = $request->get('society');

        if ($society->validation) {
            return response()->json([
                "message" => "can only make one validation data request."
            ], 400);
        }

        $validations = Validation::create([
            "work_experience" => $validated['work_experience'],
            "job_category_id" => $validated['job_category_id'],
            "job_position" => $validated['job_position'],
            "reason_accepted" => $validated['reason_accepted'],
            "society_id" => $society->id
        ]);

        return response()->json([
            "message" => "Request data validation sent successful",
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Validation $validation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Validation $validation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Validation $validation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Validation $validation)
    {
        //
    }
}