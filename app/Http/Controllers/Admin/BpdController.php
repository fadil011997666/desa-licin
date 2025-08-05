<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bpd;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BpdController extends Controller
{
    public function index()
    {
        $bpds = Bpd::all();
        return view('admin.organisasi.bpd.index', compact('bpds'));
    }

    public function create()
    {
        return view('admin.organisasi.bpd.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'required|image|max:10240',
        ]);

        if ($request->file('foto')) {
            // ✅ Simpan ke storage/app/public/bpd
            $validated['foto'] = $request->file('foto')->store('bpd', 'public');
        }

        Bpd::create($validated);
        return redirect()->route('admin.bpd.index')->with('success', 'Data BPD berhasil ditambahkan');
    }

    public function edit(Bpd $bpd)
    {
        return view('admin.organisasi.bpd.edit', compact('bpd'));
    }

    public function update(Request $request, Bpd $bpd)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'image|max:10240',
        ]);

        if ($request->file('foto')) {
            // ✅ Hapus gambar lama jika ada
            if ($bpd->foto) {
                Storage::disk('public')->delete($bpd->foto);
            }

            // ✅ Simpan gambar baru ke public
            $validated['foto'] = $request->file('foto')->store('bpd', 'public');
        }

        $bpd->update($validated);
        return redirect()->route('admin.bpd.index')->with('success', 'Data BPD berhasil diperbarui');
    }

    public function destroy(Bpd $bpd)
    {
        // ✅ Hapus file gambar dari storage
        if ($bpd->foto) {
            Storage::disk('public')->delete($bpd->foto);
        }

        $bpd->delete();
        return redirect()->route('admin.bpd.index')->with('success', 'Data BPD berhasil dihapus');
    }
}
