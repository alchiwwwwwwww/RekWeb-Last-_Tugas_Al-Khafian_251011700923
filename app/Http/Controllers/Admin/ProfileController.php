<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = CompanyProfile::first() ?? new CompanyProfile(['name' => 'Halo Cam', 'tagline' => 'Temukan kamera yang tepat untuk setiap cerita.', 'about' => 'Halo Cam adalah toko kamera dan perlengkapan fotografi.', 'address' => 'Isi alamat toko', 'phone' => 'Isi nomor WhatsApp', 'email' => 'halo@example.com']);
        return view('admin.profile.form', compact('profile'));
    }
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'tagline' => ['required', 'string', 'max:255'], 'about' => ['required', 'string', 'max:5000'], 'address' => ['required', 'string', 'max:255'], 'phone' => ['required', 'string', 'max:40'], 'email' => ['required', 'email', 'max:150'], 'instagram' => ['nullable', 'string', 'max:150'], 'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']]);
        $profile = CompanyProfile::first();
        if ($request->hasFile('logo')) {
            if ($profile?->logo) { Storage::disk('public')->delete($profile->logo); }
            $data['logo'] = $request->file('logo')->store('profile', 'public');
        }
        if ($profile) { $profile->update($data); } else { CompanyProfile::create($data); }
        return to_route('admin.profile.edit')->with('success', 'Profil Halo Cam berhasil disimpan.');
    }
}
