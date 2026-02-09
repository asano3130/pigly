<?php

namespace App\Http\Controllers;

use App\Http\Requests\GoalRequest;

class GoalController extends Controller
{
    public function edit()
    {
        $target = auth()->user()->weightTarget;
        return view('goals.edit', compact('target'));
    }

    public function update(GoalRequest $request)
    {
        auth()->user()
            ->weightTarget()
            ->updateOrCreate(
            [],
            ['target_weight' => $request->target_weight]
        );

        return redirect('/weight_logs');
    }
}
