<?php

namespace App\Http\Controllers;

use App\Http\Requests\InitialWeightRequest;

class InitialWeightController extends Controller
{
    public function create()
    {
        return view('weights.create');
    }

    public function store(InitialWeightRequest $request)
    {
        $user = auth()->user();

        $user->weightLogs()->create([
            'date' => now(),
            'weight' => $request->current_weight,
            'calories' => 0,
            'exercise_time' => '00:00',
            'exercise_content' => null,
        ]);

        $user->weightTarget()->create([
            'target_weight' => $request->target_weight
        ]);

        return redirect('/weight_logs');
    }
}
