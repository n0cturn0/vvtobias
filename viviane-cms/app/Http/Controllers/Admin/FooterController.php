<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteFooter;
use App\Models\SiteFooterNav;
use App\Models\SiteFooterSocial;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function edit()
    {
        $footer  = SiteFooter::first();
        $navLinks = SiteFooterNav::orderBy('sort_order')->get();
        $socials  = SiteFooterSocial::orderBy('sort_order')->get();
        return view('admin.footer.edit', compact('footer', 'navLinks', 'socials'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'description' => 'required',
            'copyright'   => 'required|max:200',
            'location'    => 'required|max:150',
        ]);
        SiteFooter::first()->update($data);
        return back()->with('success', 'Rodapé atualizado.');
    }

    public function updateSocial(Request $request, SiteFooterSocial $social)
    {
        $data = $request->validate([
            'label'       => 'required|max:80',
            'href'        => 'required|max:200',
            'is_whatsapp' => 'boolean',
        ]);
        $data['is_whatsapp'] = $request->boolean('is_whatsapp');
        $social->update($data);
        return back()->with('success', 'Link social atualizado.');
    }

    public function storeSocial(Request $request)
    {
        $data = $request->validate([
            'label'       => 'required|max:80',
            'href'        => 'required|max:200',
            'is_whatsapp' => 'boolean',
        ]);
        $data['is_whatsapp'] = $request->boolean('is_whatsapp');
        $data['sort_order'] = (SiteFooterSocial::max('sort_order') ?? -1) + 1;
        SiteFooterSocial::create($data);
        return back()->with('success', 'Link social adicionado.');
    }

    public function destroySocial(SiteFooterSocial $social)
    {
        $social->delete();
        return back()->with('success', 'Link removido.');
    }
}
