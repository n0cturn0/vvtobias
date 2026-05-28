<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteAbout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        $about = SiteAbout::first();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'section_label' => 'required|max:100',
            'title_before'  => 'required|max:100',
            'title_em'      => 'required|max:100',
            'title_after'   => 'required|max:150',
            'lede'          => 'required',
            'paragraph_1'   => 'required',
            'paragraph_2'   => 'nullable',
            'signature'     => 'required|max:100',
            'visual_alt'    => 'required|max:150',
            'quote_text'    => 'required',
            'quote_source'  => 'required|max:150',
            'visual'        => 'nullable|image|mimes:jpeg,jpg,png,webp,avif|max:4096',
        ]);

        $about = SiteAbout::first();

        if ($request->hasFile('visual')) {
            if ($about->visual_src && str_starts_with($about->visual_src, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $about->visual_src));
            }
            $path = $request->file('visual')->store('uploads/about', 'public');
            $data['visual_src'] = Storage::url($path);
        }

        unset($data['visual']);
        $about->update($data);

        return back()->with('success', 'Seção Sobre atualizada com sucesso.');
    }
}
