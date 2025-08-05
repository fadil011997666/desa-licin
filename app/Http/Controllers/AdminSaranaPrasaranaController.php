<?php

namespace App\Http\Controllers;

use App\Models\SaranaPrasarana;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class AdminSaranaPrasaranaController extends Controller
{
    public function index()
    {
        $saranaPrasaranas = SaranaPrasarana::all();
        return view('admin.sarana-prasarana.index', compact('saranaPrasaranas'));
    }

    public function create()
    {
        return view('admin.sarana-prasarana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'jumlah'   => 'required|integer|min:0',
        ]);

        SaranaPrasarana::create($request->all());

        return redirect('/admin/sarana-prasarana')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(SaranaPrasarana $saranaPrasarana)
    {
        return view('admin.sarana-prasarana.edit', [
            'sarana' => $saranaPrasarana
        ]);
    }

    public function update(Request $request, SaranaPrasarana $saranaPrasarana)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'jumlah'   => 'required|integer|min:0',
        ]);

        $saranaPrasarana->update($request->all());

        return redirect('/admin/sarana-prasarana')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(SaranaPrasarana $saranaPrasarana)
    {
        $saranaPrasarana->delete();
        return redirect('/admin/sarana-prasarana')->with('success', 'Data berhasil dihapus!');
    }
}
