<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lpmd;
use Illuminate\Support\Facades\Storage;

class LpmdController extends Controller
{
    public function index()
    {
        $lpmds = Lpmd::all();
        return view('admin.organisasi.lpmd.index', compact('lpmds'));
    }

    public function create()
    {
        return view('admin.organisasi.lpmd.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('lpmd', 'public');
        }

        Lpmd::create($validated);
        return redirect()->route('admin.lpmd.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(Lpmd $lpmd)
    {
        return view('admin.organisasi.lpmd.edit', compact('lpmd'));
    }

    public function update(Request $request, Lpmd $lpmd)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('foto')) {
            if ($lpmd->foto) {
                Storage::disk('public')->delete($lpmd->foto);
            }
            $validated['foto'] = $request->file('foto')->store('lpmd', 'public');
        }

        $lpmd->update($validated);
        return redirect()->route('admin.lpmd.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Lpmd $lpmd)
    {
        if ($lpmd->foto) {
            Storage::disk('public')->delete($lpmd->foto);
        }

        $lpmd->delete();
        return redirect()->route('admin.lpmd.index')->with('success', 'Data berhasil dihapus.');
    }
}
