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
            return redirect()
                ->route('projects.index')
                ->with('warning', 'You must be logged in to add a project.');
        }

        return view('projects.create');
    }


    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()
                ->route('projects.index')
                ->with('warning', 'Guests cannot add projects.');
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
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }


        try {

            $data = $request->only([
                'title',
                'description',
                'tech_stack',
                'github_link',
                'demo_link'
            ]);


            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $filename = time().'_'.$image->getClientOriginalName();


                // InfinityFree public directory
                $uploadPath = base_path('images/projects');


                // Create folder if missing
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }


                $image->move($uploadPath, $filename);


                // Save browser-accessible path
                $data['image'] = 'images/projects/'.$filename;
            }


            Project::create($data);


            return redirect()
                ->route('projects.index')
                ->with('success', 'Project added successfully!');


        } catch (\Exception $e) {

            return redirect()
                ->route('projects.index')
                ->with('error', $e->getMessage());
        }
    }



    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }



    public function edit(Project $project)
    {
        if (!Auth::check()) {
            return redirect()
                ->route('projects.index')
                ->with('warning', 'You must be logged in to edit a project.');
        }


        return view('projects.edit', compact('project'));
    }




    public function update(Request $request, Project $project)
    {
        if (!Auth::check()) {
            return redirect()
                ->route('projects.index')
                ->with('warning', 'Guests cannot update projects.');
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

            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }



        try {

            $data = $request->only([
                'title',
                'description',
                'tech_stack',
                'github_link',
                'demo_link'
            ]);



            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $filename = time().'_'.$image->getClientOriginalName();


                $uploadPath = base_path('images/projects');


                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }


                $image->move($uploadPath, $filename);


                $data['image'] = 'images/projects/'.$filename;
            }



            $project->update($data);



            return redirect()
                ->route('projects.index')
                ->with('success', 'Project updated successfully!');



        } catch (\Exception $e) {

            return redirect()
                ->route('projects.index')
                ->with('error', $e->getMessage());
        }
    }




    public function destroy(Project $project)
    {
        if (!Auth::check()) {
            return redirect()
                ->route('projects.index')
                ->with('warning', 'Guests cannot delete projects.');
        }


        try {

            $project->delete();


            return redirect()
                ->route('projects.index')
                ->with('success', 'Project deleted successfully!');


        } catch (\Exception $e) {

            return redirect()
                ->route('projects.index')
                ->with('error', 'Failed to delete project.');
        }
    }
}