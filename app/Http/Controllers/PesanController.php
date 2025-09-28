<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use App\Mail\BalasanPesanMail;
use Illuminate\Support\Facades\Mail;

class PesanController extends Controller
{
    // Simpan pesan dari form publik
    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);

        Pesan::create($request->only(['nama','email','pesan']));

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    // Admin - tampilkan semua pesan
    public function index()
    {
        $pesans = Pesan::latest()->get();
        return view('admin.pesan.index', compact('pesans'));
    }

    // Admin - detail pesan
    public function show(Pesan $pesan)
    {
        return view('admin.pesan.show', compact('pesan'));
    }

    // Admin - balas pesan (simpan + kirim email)
    public function reply(Request $request, Pesan $pesan)
    {
        $request->validate([
            'balasan' => 'required|string',
        ]);

        // Simpan balasan ke database
        $pesan->update([
            'balasan' => $request->balasan,
        ]);

        // Kirim email ke user
        Mail::to($pesan->email)->send(
            new BalasanPesanMail($pesan->nama, $request->balasan)
        );

        return redirect()->route('pesan.show', $pesan)
                         ->with('success', 'Balasan berhasil dikirim ke email pengguna.');
    }

    // Admin - hapus pesan
    public function destroy(Pesan $pesan)
    {
        $pesan->delete();
        return redirect()->route('pesan.index')
                         ->with('success', 'Pesan berhasil dihapus.');
    }
}
