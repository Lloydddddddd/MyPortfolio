<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('projects.index')->with('warning', 'You must be logged in to add a project.');
        }

        return view('projects.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('projects.index')->with('warning', 'Guests cannot add projects.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'github_link' => 'nullable|url',
            'demo_link' => 'nullable|url',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('warning', 'Please fix the validation errors before submitting.');
        }

        try {
            $data = $request->all();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('projects', 'public');
            }

            Project::create($data);

            return redirect()->route('projects.index')->with('success', 'Project added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('projects.index')->with('error', 'Failed to add project.');
        }
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        if (!Auth::check()) {
            return redirect()->route('projects.index')->with('warning', 'You must be logged in to edit a project.');
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if (!Auth::check()) {
            return redirect()->route('projects.index')->with('warning', 'Guests cannot update projects.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'github_link' => 'nullable|url',
            'demo_link' => 'nullable|url',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('warning', 'Please fix the validation errors before submitting.');
        }

        try {
            $data = $request->all();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('projects', 'public');
            }

            $project->update($data);

            return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('projects.index')->with('error', 'Failed to update project.');
        }
    }

    public function destroy(Project $project)
    {
        if (!Auth::check()) {
            return redirect()->route('projects.index')->with('warning', 'Guests cannot delete projects.');
        }

        try {
            $project->delete();
            return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('projects.index')->with('error', 'Failed to delete project.');
        }
    }
}