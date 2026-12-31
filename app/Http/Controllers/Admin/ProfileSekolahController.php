<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ProfilSekolah;

class ProfileSekolahController extends Controller
{

public function user()
{
    $profilSekolah = ProfilSekolah::first();

    return view('profile', compact('profilSekolah'));
}
public function edit()
    {
        $profilSekolah = ProfilSekolah::firstOrFail();

        return view('admin.profile.edit', compact('profilSekolah'));
    }


    public function update(Request $request)
    {
        $profilSekolah = ProfilSekolah::firstOrFail();

        $request->validate([
            'nama_sekolah' => 'nullable|string|max:255',
            'nama_singkat' => 'nullable|string|max:255',

            'deskripsi_singkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',

            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',

            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'visi' => 'nullable|string',
            'misi' => 'nullable|string',

            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'tiktok' => 'nullable|url|max:255',
        ]);


        // =====================================================
        // DATA PROFILE
        // =====================================================

        $profilSekolah->nama_sekolah = $request->nama_sekolah;
        $profilSekolah->nama_singkat = $request->nama_singkat;

        $profilSekolah->deskripsi_singkat = $request->deskripsi_singkat;
        $profilSekolah->deskripsi = $request->deskripsi;

        $profilSekolah->alamat = $request->alamat;
        $profilSekolah->telepon = $request->telepon;
        $profilSekolah->email = $request->email;
        $profilSekolah->website = $request->website;

        $profilSekolah->visi = $request->visi;
        $profilSekolah->misi = $request->misi;

        $profilSekolah->facebook = $request->facebook;
        $profilSekolah->instagram = $request->instagram;
        $profilSekolah->youtube = $request->youtube;
        $profilSekolah->tiktok = $request->tiktok;


        // =====================================================
        // LOGO
        // =====================================================

        if ($request->hasFile('logo')) {

            if (
                $profilSekolah->logo &&
                Storage::disk('public')->exists($profilSekolah->logo)
            ) {
                Storage::disk('public')->delete($profilSekolah->logo);
            }

            $profilSekolah->logo =
                $request->file('logo')->store('profile', 'public');
        }


        // =====================================================
        // FOTO SEKOLAH
        // =====================================================

        if ($request->hasFile('foto')) {

            if (
                $profilSekolah->foto &&
                Storage::disk('public')->exists($profilSekolah->foto)
            ) {
                Storage::disk('public')->delete($profilSekolah->foto);
            }

            $profilSekolah->foto =
                $request->file('foto')->store('profile', 'public');
        }


        $profilSekolah->save();


        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profile sekolah berhasil diperbarui.');
    }
}

