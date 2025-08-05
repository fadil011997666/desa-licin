<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KarangTaruna;
use Illuminate\Support\Facades\Storage;

class KarangTarunaController extends Controller
{
    public function index()
    {
        $karangTarunas = KarangTaruna::all();
        return view('admin.organisasi.karang-taruna.index', compact('karangTarunas'));
    }

    public function create()
    {
        return view('admin.organisasi.karang-taruna.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->file('foto')) {
            $validated['foto'] = $request->file('foto')->store('karang-taruna', 'public');
        }

        KarangTaruna::create($validated);
        return redirect()->route('admin.karang-taruna.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(KarangTaruna $karangTaruna)
    {
        return view('admin.organisasi.karang-taruna.edit', compact('karangTaruna'));
    }

    public function update(Request $request, KarangTaruna $karangTaruna)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->file('foto')) {
            if ($karangTaruna->foto) {
                Storage::disk('public')->delete($karangTaruna->foto);
            }
            $validated['foto'] = $request->file('foto')->store('karang-taruna', 'public');
        }

        $karangTaruna->update($validated);
        return redirect()->route('admin.karang-taruna.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(KarangTaruna $karangTaruna)
    {
        if ($karangTaruna->foto) {
            Storage::disk('public')->delete($karangTaruna->foto);
        }

        $karangTaruna->delete();
        return redirect()->route('admin.karang-taruna.index')->with('success', 'Data berhasil dihapus.');
    }
}
