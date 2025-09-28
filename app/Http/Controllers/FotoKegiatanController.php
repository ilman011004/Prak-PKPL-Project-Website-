<?php

namespace App\Http\Controllers;

use App\Models\FotoKegiatan;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoKegiatanController extends Controller
{
    public function index(Program $program)
    {
        $fotos = $program->fotos; // relasi dari Program ke FotoKegiatan
        return view('admin.fotokegiatan.index', compact('program', 'fotos'));
    }

    public function create(Program $program)
    {
        return view('admin.fotokegiatan.create', compact('program'));
    }

    public function store(Request $request, Program $program)
    {
        $request->validate([
            'image'   => 'required|image|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $path = $request->file('image')->store('fotokegiatan', 'public');

        FotoKegiatan::create([
            'program_id' => $program->id,
            'image'      => $path,
            'caption'    => $request->caption,
        ]);

        return redirect()->route('fotokegiatan.index', $program)
                         ->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Program $program, FotoKegiatan $foto)
    {
        return view('admin.fotokegiatan.edit', compact('program', 'foto'));
    }

    public function update(Request $request, Program $program, FotoKegiatan $foto)
    {
        $request->validate([
            'image'   => 'nullable|image|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($foto->image);
            $path = $request->file('image')->store('fotokegiatan', 'public');
            $foto->image = $path;
        }

        $foto->caption = $request->caption;
        $foto->save();

        return redirect()->route('fotokegiatan.index', $program)
                         ->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Program $program, FotoKegiatan $foto)
    {
        Storage::disk('public')->delete($foto->image);
        $foto->delete();

        return redirect()->route('fotokegiatan.index', $program)
                         ->with('success', 'Foto berhasil dihapus.');
    }
}
