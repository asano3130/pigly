<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WeightLog;
use App\Http\Requests\WeightLogRequest;

class WeightLogController extends Controller
{

    public function index(Request $request)
    {
        $user = auth()->user();

        $logs = $user->weightLogs()
            ->latest()
            ->paginate(8);

        $latestWeight = $user->weightLogs()
            ->latest()
            ->value('weight');

        $targetWeight = optional($user->weightTarget)->target_weight;

        $diff = null;
        if ($latestWeight && $targetWeight) {
            $diff = $latestWeight - $targetWeight;
        }

        return view('dashboard.index', compact(
            'logs',
            'latestWeight',
            'targetWeight',
            'diff'
        ));
    }


    public function create()
    {
        return view('weights.create');
    }

    public function store(WeightLogRequest $request)
    {
        auth()->user()
        ->weightLogs()
        ->create($request->validated());

        return redirect('/weight_logs');
    }


    public function edit(WeightLog $weightLog)
    {
        return view('profile.edit', [
            'weightLog' => $weightLog
        ]);
    }



    public function update(WeightLogRequest $request, WeightLog $weightLog)
    {
        $weightLog->update($request->validated());

        return redirect('/weight_logs');
    }


    public function destroy(WeightLog $weightLog)
    {
        $weightLog->delete();

        return redirect('/weight_logs');
    }

    public function search(Request $request)
    {
        $query = auth()->user()->weightLogs();

        if ($request->from && $request->to) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        $logs = $query->latest()->paginate(8);

        return view('dashboard.index', compact('logs'));
    }
}
