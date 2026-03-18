<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function create($subject_id)
{
    return view('activities.create', compact('subject_id'));
}

public function store(Request $request)
{
    Activity::create($request->all());
    return redirect()->route('subjects.show', $request->subject_id);
}

public function edit(Activity $activity)
{
    return view('activities.edit', compact('activity'));
}

public function update(Request $request, Activity $activity)
{
    $activity->update($request->all());
    return redirect()->route('subjects.show', $activity->subject_id);
}

public function destroy(Activity $activity)
{
    $subject_id = $activity->subject_id;
    $activity->delete();
    return redirect()->route('subjects.show', $subject_id);
}
}
