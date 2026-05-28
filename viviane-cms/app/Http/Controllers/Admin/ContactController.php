<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function edit()
    {
        $contact = SiteContact::first();
        return view('admin.contact.edit', compact('contact'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'section_label' => 'required|max:100',
            'title_before'  => 'required|max:100',
            'title_em'      => 'required|max:100',
            'title_after'   => 'required|max:150',
            'wa_group_url'  => 'required|url|max:500',
            'wa_eyebrow'    => 'required|max:150',
            'wa_title'      => 'required|max:200',
            'wa_cta'        => 'required|max:80',
            'wa_helper'     => 'required|max:200',
        ]);

        SiteContact::first()->update($data);
        return back()->with('success', 'Seção Contato atualizada com sucesso.');
    }
}
