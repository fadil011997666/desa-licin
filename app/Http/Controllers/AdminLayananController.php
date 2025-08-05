<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminLayananController extends Controller
{
    public function index()
    {
        return view('admin.layanan.index', [
            'layanans' => Layanan::orderBy('id', 'DESC')->get()
        ]);
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'layanan'     => 'required',
            'persyaratan' => 'required',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ], [
            'layanan.required'     => 'Form wajib di isi !',
            'persyaratan.required' => 'Form wajib di isi!',
            'gambar.image'         => 'File harus berupa gambar',
            'gambar.mimes'         => 'Format gambar tidak didukung',
            'gambar.max'           => 'Ukuran gambar maksimal 10MB',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('layanan', 'public');
        }

        Layanan::create([
            'layanan'     => $request->layanan,
            'persyaratan' => $request->persyaratan,
            'user_id'     => auth()->user()->id,
            'gambar'      => $gambarPath,
        ]);

        return redirect('/admin/layanan')->with('success', 'Berhasil menambahkan informasi layanan baru');
    }

    public function edit(string $id)
    {
        $layanan = Layanan::find($id);
        return view('admin.layanan.edit', [
            'layanan' => $layanan
        ]);
    }

    public function update(Request $request, string $id)
    {
        $layanan = Layanan::find($id);

        $validator = Validator::make($request->all(), [
            'layanan'     => 'required',
            'persyaratan' => 'required',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ], [
            'layanan.required'     => 'Form wajib di isi !',
            'persyaratan.required' => 'Form wajib di isi!',
            'gambar.image'         => 'File harus berupa gambar',
            'gambar.mimes'         => 'Format gambar tidak didukung',
            'gambar.max'           => 'Ukuran gambar maksimal 10MB',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Hapus gambar lama jika ada gambar baru
        if ($request->hasFile('gambar')) {
            if ($layanan->gambar && Storage::disk('public')->exists($layanan->gambar)) {
                Storage::disk('public')->delete($layanan->gambar);
            }
            $gambarBaru = $request->file('gambar')->store('layanan', 'public');
            $layanan->gambar = $gambarBaru;
        }

        $layanan->layanan = $request->layanan;
        $layanan->persyaratan = $request->persyaratan;
        $layanan->save();

        return redirect('/admin/layanan')->with('success', 'Berhasil memperbarui data informasi layanan');
    }

    public function destroy(string $id)
    {
        $layanan = Layanan::find($id);

        // Hapus gambar dari storage
        if ($layanan->gambar && Storage::disk('public')->exists($layanan->gambar)) {
            Storage::disk('public')->delete($layanan->gambar);
        }

        $layanan->delete();

        return redirect()->back()->with('success', 'Berhasil menghapus data');
    }
}
