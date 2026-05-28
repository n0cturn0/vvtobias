<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteBrand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function edit()
    {
        $brand = SiteBrand::first();
        return view('admin.brand.edit', compact('brand'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'initials' => 'required|max:10',
            'name'     => 'required|max:100',
            'tagline'  => 'required|max:150',
        ]);

        SiteBrand::first()->update($data);

        return back()->with('success', 'Identidade atualizada com sucesso.');
    }
}
