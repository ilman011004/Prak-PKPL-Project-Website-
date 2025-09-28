<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        Log::info('BeritaController@index - Loading admin berita index');
        $berita = Berita::latest()->get();
        Log::info('BeritaController@index - Loaded berita count: ' . $berita->count());
        return view('berita.index', compact('berita'));
    }

    /**
     * Public page showing all berita (news) with landing page palette
     */
    public function publicIndex()
    {
        Log::info('BeritaController@publicIndex - Loading public berita index');
        $berita = Berita::latest()->paginate(9); // paginate for better UX
        Log::info('BeritaController@publicIndex - Loaded berita count: ' . $berita->total());
        return view('beritaPage.allberita', compact('berita'));
    }

    public function create()
    {
        Log::info('BeritaController@create - Loading create form');
        return view('berita.create');
    }

    public function store(Request $request)
    {
        Log::info('BeritaController@store - Starting store process', [
            'request_data' => $request->except(['gambar']),
            'has_image' => $request->hasFile('gambar'),
            'image_size' => $request->hasFile('gambar') ? $request->file('gambar')->getSize() : null
        ]);

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'sumber' => 'nullable|string|max:255',
            'judul_sumber' => 'nullable|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:40960'
        ], [
            'judul.required' => 'Judul harus diisi',
            'isi.required' => 'Isi berita harus diisi',
            'sumber.max' => 'Sumber maksimal 255 karakter',
            'judul_sumber.max' => 'Judul sumber maksimal 255 karakter',
            'gambar.required' => 'Gambar harus diupload',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 40MB'
        ]);

        Log::info('BeritaController@store - Validation passed');

        // Custom validation: if one is filled, the other must be filled too
        if (!empty($request->sumber) && empty($request->judul_sumber)) {
            Log::warning('BeritaController@store - Custom validation failed: sumber filled but judul_sumber empty');
            return redirect()->back()->withErrors(['judul_sumber' => 'Judul sumber harus diisi jika sumber diisi'])->withInput();
        }
        
        if (!empty($request->judul_sumber) && empty($request->sumber)) {
            Log::warning('BeritaController@store - Custom validation failed: judul_sumber filled but sumber empty');
            return redirect()->back()->withErrors(['sumber' => 'Sumber harus diisi jika judul sumber diisi'])->withInput();
        }

        Log::info('BeritaController@store - Custom validation passed');

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            // Generate unique filename
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug($request->judul) . '.' . $file->getClientOriginalExtension();
            
            Log::info('BeritaController@store - Processing image upload', [
                'original_name' => $file->getClientOriginalName(),
                'generated_filename' => $filename,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);
            
            // Store in storage/app/public/berita
            $gambarPath = $file->storeAs('berita', $filename, 'public');
            Log::info('BeritaController@store - Image uploaded successfully', ['path' => $gambarPath]);
        }

        try {
            $berita = Berita::create([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'sumber' => $request->sumber,
                'judul_sumber' => $request->judul_sumber,
                'gambar' => $gambarPath
            ]);

            Log::info('BeritaController@store - Berita created successfully', [
                'berita_id' => $berita->id,
                'judul' => $berita->judul
            ]);

            return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('BeritaController@store - Failed to create berita', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Delete uploaded image if database creation failed
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
                Log::info('BeritaController@store - Cleaned up uploaded image after database error');
            }
            
            return redirect()->back()->withErrors(['error' => 'Gagal menyimpan berita: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Berita $berita)
    {
        Log::info('BeritaController@show - Loading admin berita detail', ['berita_id' => $berita->id]);
        return view('berita.show', compact('berita'));
    }

    /**
     * Public single news page using landing palette
     */
    public function publicShow(Berita $berita)
    {
        Log::info('BeritaController@publicShow - Loading public berita detail', [
            'berita_id' => $berita->id,
            'judul' => $berita->judul
        ]);
        return view('beritaPage.berita', compact('berita'));
    }

    public function edit(Berita $berita)
    {
        Log::info('BeritaController@edit - Loading edit form', ['berita_id' => $berita->id]);
        return view('berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        Log::info('BeritaController@update - Starting update process', [
            'berita_id' => $berita->id,
            'request_data' => $request->except(['gambar']),
            'has_image' => $request->hasFile('gambar'),
            'current_image' => $berita->gambar
        ]);

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'sumber' => 'nullable|string|max:255',
            'judul_sumber' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:40960'
        ], [
            'judul.required' => 'Judul harus diisi',
            'isi.required' => 'Isi berita harus diisi',
            'sumber.max' => 'Sumber maksimal 255 karakter',
            'judul_sumber.max' => 'Judul sumber maksimal 255 karakter',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 40MB'
        ]);

        Log::info('BeritaController@update - Validation passed');

        // Custom validation: if one is filled, the other must be filled too
        if (!empty($request->sumber) && empty($request->judul_sumber)) {
            Log::warning('BeritaController@update - Custom validation failed: sumber filled but judul_sumber empty');
            return redirect()->back()->withErrors(['judul_sumber' => 'Judul sumber harus diisi jika sumber diisi'])->withInput();
        }
        
        if (!empty($request->judul_sumber) && empty($request->sumber)) {
            Log::warning('BeritaController@update - Custom validation failed: judul_sumber filled but sumber empty');
            return redirect()->back()->withErrors(['sumber' => 'Sumber harus diisi jika judul sumber diisi'])->withInput();
        }

        Log::info('BeritaController@update - Custom validation passed');

        // Handle image upload
        if ($request->hasFile('gambar')) {
            Log::info('BeritaController@update - Processing new image upload');
            
            // Delete old image if exists
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
                Log::info('BeritaController@update - Deleted old image', ['old_image' => $berita->gambar]);
            }
            
            // Upload new image
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug($request->judul) . '.' . $file->getClientOriginalExtension();
            $gambarPath = $file->storeAs('berita', $filename, 'public');
            
            Log::info('BeritaController@update - New image uploaded successfully', [
                'original_name' => $file->getClientOriginalName(),
                'generated_filename' => $filename,
                'path' => $gambarPath,
                'file_size' => $file->getSize()
            ]);
            
            $berita->gambar = $gambarPath;
        } else {
            Log::info('BeritaController@update - No new image uploaded, keeping existing image');
        }

        try {
            $berita->update([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'sumber' => $request->sumber,
                'judul_sumber' => $request->judul_sumber,
                'gambar' => $berita->gambar
            ]);

            Log::info('BeritaController@update - Berita updated successfully', [
                'berita_id' => $berita->id,
                'updated_fields' => [
                    'judul' => $request->judul,
                    'has_sumber' => !empty($request->sumber),
                    'has_judul_sumber' => !empty($request->judul_sumber),
                    'gambar_path' => $berita->gambar
                ]
            ]);

            return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('BeritaController@update - Failed to update berita', [
                'berita_id' => $berita->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui berita: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Berita $berita)
    {
        Log::info('BeritaController@destroy - Starting delete process', [
            'berita_id' => $berita->id,
            'judul' => $berita->judul,
            'has_image' => !empty($berita->gambar),
            'image_path' => $berita->gambar
        ]);

        try {
            // Delete image file if exists
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
                Log::info('BeritaController@destroy - Image deleted successfully', ['image_path' => $berita->gambar]);
            } else {
                Log::info('BeritaController@destroy - No image to delete or image not found');
            }
            
            $berita->delete();
            
            Log::info('BeritaController@destroy - Berita deleted successfully', ['berita_id' => $berita->id]);
            
            return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('BeritaController@destroy - Failed to delete berita', [
                'berita_id' => $berita->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('berita.index')->withErrors(['error' => 'Gagal menghapus berita: ' . $e->getMessage()]);
        }
    }

    // Method for public landing page
    public function getLatestNews()
    {
        Log::info('BeritaController@getLatestNews - Getting latest 6 news for landing page');
        $latest = Berita::latest()->take(6)->get();
        Log::info('BeritaController@getLatestNews - Returned news count: ' . $latest->count());
        return $latest;
    }
}