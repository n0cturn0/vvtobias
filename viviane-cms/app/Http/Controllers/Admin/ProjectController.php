<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteProject;
use App\Models\SiteProjectsHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $header   = SiteProjectsHeader::first();
        $projects = SiteProject::orderBy('sort_order')->get();
        return view('admin.projects.index', compact('header', 'projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'size'        => 'required|in:big,med,tall,wide,sm',
            'alt'         => 'required|max:150',
            'tag'         => 'required|max:80',
            'year'        => 'required|max:10',
            'title'       => 'required|max:150',
            'description' => 'required',
            'active'      => 'boolean',
            'image'       => 'required|image|mimes:jpeg,jpg,png,webp,avif|max:4096',
        ]);

        $path = $request->file('image')->store('uploads/projects', 'public');
        $data['src'] = Storage::url($path);
        $data['sort_order'] = (SiteProject::max('sort_order') ?? -1) + 1;
        $data['active'] = $request->boolean('active', true);
        unset($data['image']);

        SiteProject::create($data);
        return redirect()->route('admin.projects.index')->with('success', 'Projeto criado.');
    }

    public function edit(SiteProject $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, SiteProject $project)
    {
        $data = $request->validate([
            'size'        => 'required|in:big,med,tall,wide,sm',
            'alt'         => 'required|max:150',
            'tag'         => 'required|max:80',
            'year'        => 'required|max:10',
            'title'       => 'required|max:150',
            'description' => 'required',
            'active'      => 'boolean',
            'image'       => 'nullable|image|mimes:jpeg,jpg,png,webp,avif|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($project->src && str_starts_with($project->src, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $project->src));
            }
            $path = $request->file('image')->store('uploads/projects', 'public');
            $data['src'] = Storage::url($path);
        }

        $data['active'] = $request->boolean('active');
        unset($data['image']);
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Projeto atualizado.');
    }

    public function destroy(SiteProject $project)
    {
        if ($project->src && str_starts_with($project->src, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $project->src));
        }
        $project->delete();
        return back()->with('success', 'Projeto removido.');
    }

    public function updateHeader(Request $request)
    {
        $data = $request->validate([
            'section_label' => 'required|max:100',
            'title_before'  => 'required|max:100',
            'title_em'      => 'required|max:100',
            'title_after'   => 'required|max:150',
        ]);
        SiteProjectsHeader::first()->update($data);
        return back()->with('success', 'Cabeçalho atualizado.');
    }
}
