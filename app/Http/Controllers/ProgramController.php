<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Category;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::with('category')->latest()->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.programs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only('title', 'description', 'category_id');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        Program::create($data);

        return redirect()->route('programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        $categories = Category::all();
        return view('admin.programs.edit', compact('program', 'categories'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only('title', 'description', 'category_id');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        return redirect()->route('programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program berhasil dihapus.');
    }

    // ✅ Detail Program (show)
    public function show(Program $program)
    {
        // Ambil relasi kategori & semua foto kegiatan
        $program->load(['category', 'fotos']);

        // Ambil program lain dengan kategori yang sama (kecuali yang sedang dibuka)
        $otherPrograms = Program::where('category_id', $program->category_id)
            ->where('id', '!=', $program->id)
            ->latest()
            ->take(3)
            ->get();

        return view('menu.program-show', compact('program', 'otherPrograms'));
    }
}
