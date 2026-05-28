<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteHeroTicker;
use Illuminate\Http\Request;

class HeroTickerController extends Controller
{
    public function index()
    {
        $tickers = SiteHeroTicker::orderBy('sort_order')->get();
        return view('admin.hero.tickers', compact('tickers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['text' => 'required|max:150']);
        $max = SiteHeroTicker::max('sort_order') ?? -1;
        SiteHeroTicker::create(['text' => $data['text'], 'sort_order' => $max + 1]);
        return back()->with('success', 'Item adicionado.');
    }

    public function update(Request $request, SiteHeroTicker $heroTicker)
    {
        $data = $request->validate(['text' => 'required|max:150']);
        $heroTicker->update($data);
        return back()->with('success', 'Item atualizado.');
    }

    public function destroy(SiteHeroTicker $heroTicker)
    {
        $heroTicker->delete();
        return back()->with('success', 'Item removido.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);
        foreach ($request->order as $position => $id) {
            SiteHeroTicker::where('id', $id)->update(['sort_order' => $position]);
        }
        return response()->json(['ok' => true]);
    }
}
