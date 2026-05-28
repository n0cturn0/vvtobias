<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteHeroStat;
use Illuminate\Http\Request;

class HeroStatController extends Controller
{
    public function index()
    {
        $stats = SiteHeroStat::orderBy('sort_order')->get();
        return view('admin.hero.stats', compact('stats'));
    }

    public function update(Request $request, SiteHeroStat $heroStat)
    {
        $data = $request->validate([
            'value'  => 'required|max:20',
            'accent' => 'nullable|max:5',
            'label'  => 'required|max:150',
        ]);
        $heroStat->update($data);
        return back()->with('success', 'Estatística atualizada.');
    }
}
