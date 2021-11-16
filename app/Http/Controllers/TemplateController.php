<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Data Template';
        $data['q'] = $request->q;
        $data['rows'] = Template::where('message', 'like', '%' . $request->q . '%')->get();
        return view('template.index', $data);
    }

    public function create(Request $request)
    {
        $data['title'] = 'Tambah Template';
        return view('template.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
        ]);

        $template = new Template();
        $template->message = $request->message;
        $template->save();
        return redirect('template')->with('success', 'Tambah Data Berhasil');
    }

    public function show(Template $template)
    {
    }

    public function edit(Template $template)
    {
        $data['title'] = 'Edit Template';
        $data['row'] = $template;
        return view('template.edit', $data);
    }

    public function update(Request $request, Template $template)
    {
        $request->validate([
            'message' => 'required',
        ]);

        $template->message = $request->message;
        $template->save();
        return redirect('template')->with('success', 'Ubah Data Berhasil');
    }

    public function destroy(Template $template)
    {
        $template->delete();
        return redirect('template')->with('success', 'Hapus Data Berhasil');
    }
}
