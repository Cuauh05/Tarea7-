<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }


public function create()
{
    return view('subjects.create');
}

public function store(Request $request)
{
    Subject::create($request->all());
    return redirect()->route('subjects.index');
}

public function show(Subject $subject)
{
    $activities = $subject->activities;
    return view('subjects.show', compact('subject', 'activities'));
}
}
