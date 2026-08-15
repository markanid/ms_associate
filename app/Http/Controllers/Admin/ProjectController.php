<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    use StoresImages;

    public function index()
    {
        $projects = Project::oldest('created_at')->get();
        $data = [
            'projects' => $projects,
            'title'    => 'Project List',
            'page'     => 'Project'
        ];
        return view('admin.projects.index', $data);   
    }

    public function createOrEdit($id = null)
    {
        $project = $id ? Project::with('category')->findOrFail($id): new Project();
        $categories         = Category::all();
        $data['title']      = $id ? "Edit Project" : "Create Project";
        $data['categories'] = $categories;
        $data['project']    = $project;
        $data['page']       = "Project";
        return view('admin.projects.create', $data);
    }

    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
                'name'          => 'required|string|max:100',
                'category_id'   => 'required|integer',
                'featured'      => 'nullable|boolean',
                'description'   => 'required|string|max:500',
                'image'         => 'image|mimes:jpeg,png,jpg,gif,webp,avif|max:10240', // 10MB
                'image_alt'     => 'required|string|max:500', 
                'keyword'       => 'nullable|string',
        ]);

        $isNew      = empty($request->id);
        $project    = $isNew ? new Project() : Project::findOrFail($request->id);
        $oldImage   = $project->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'), 'projects');
        }
        $validated['slug'] = Str::slug($request->name, '-');

        $project = Project::updateOrCreate(
            ['id' => $request->id ?? null], 
            $validated
        );

        if (isset($validated['image'])) {
            $this->deleteImage($oldImage, 'projects');
        }

        return redirect()->route('projects.index')->with(
            $isNew ? 'success' : 'success',
            $isNew ? 'Project created successfully.' : 'Project details updated successfully.'
        );
    }

    public function show($slug=null)
    {
        $project = Project::with('category')->where('slug', $slug)->firstOrFail();
        $data['project']    = $project;
        $data['title']      = "Project View";
        $data['page']       = "Project";
        return view('admin.projects.view',$data);      
    }
    
    public function destroy($id=null)
    {
        $project = Project::findOrFail($id);
        if (!empty($project->image) && Storage::disk('public')->exists('projects/' . $project->image)) {
            Storage::disk('public')->delete('projects/' . $project->image);
        }
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Record deleted successfully');
    }
}
