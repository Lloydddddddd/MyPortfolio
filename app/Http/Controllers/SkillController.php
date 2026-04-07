<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::all();
        return view('skills.index', compact('skills'));
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|in:frontend,backend,database',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $skill = new Skill([
            'name'     => $request->name,
            'category' => $request->category,
            'user_id'  => auth()->id(),
        ]);

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->store('skills', 'public');
            $skill->image = $filename;
        }

        $skill->save();

        return redirect()->route('skills.index')->with('success', 'Skill added successfully!');
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|in:frontend,backend,database',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $skill->name     = $request->name;
        $skill->category = $request->category;

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->store('skills', 'public');
            $skill->image = $filename;
        }

        $skill->save();

        return redirect()->route('skills.index')->with('success', 'Skill updated successfully!');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('skills.index')->with('success', 'Skill deleted successfully!');
    }

    public function landing()
    {
        return view('landing');
    }

    public function public()
    {
        $frontend = Skill::where('category', 'frontend')->get();
        $backend  = Skill::where('category', 'backend')->get();
        $database = Skill::where('category', 'database')->get();

        return view('skills.showcase', compact('frontend', 'backend', 'database'));
    }
}