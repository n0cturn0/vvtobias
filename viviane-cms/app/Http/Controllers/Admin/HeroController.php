<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteHero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function edit()
    {
        $hero = SiteHero::first();
        return view('admin.hero.edit', compact('hero'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'eyebrow'             => 'required|max:200',
            'role'                => 'required|max:150',
            'headline'            => 'required',
            'portrait_alt'        => 'required|max:150',
            'years_value'         => 'required|max:20',
            'years_label'         => 'required|max:80',
            'cta_primary_label'   => 'required|max:80',
            'cta_primary_href'    => 'required|max:200',
            'cta_secondary_label' => 'required|max:80',
            'cta_secondary_href'  => 'required|max:200',
            'portrait'            => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        $hero = SiteHero::first();

        if ($request->hasFile('portrait')) {
            if ($hero->portrait_src && str_starts_with($hero->portrait_src, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $hero->portrait_src));
            }
            $path = $request->file('portrait')->store('uploads/hero', 'public');
            $data['portrait_src'] = Storage::url($path);
        }

        unset($data['portrait']);
        $hero->update($data);

        return back()->with('success', 'Hero atualizado com sucesso.');
    }
}
