<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function edit()
    {
        $view = Auth::user()->role === 'admin' ? 'admin.profil' : 'user.profil';

        return view($view, ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'profile_picture.required' => 'Pilih foto terlebih dahulu.',
            'profile_picture.image'    => 'File harus berupa gambar.',
            'profile_picture.mimes'    => 'Format foto harus jpeg, png, jpg, atau gif.',
            'profile_picture.max'      => 'Ukuran foto maksimal 2 MB.',
            'profile_picture.uploaded' => 'Upload gagal. Ukuran file melebihi batas server.',
        ]);

        $user = Auth::user();

        // Hapus foto lama kalau ada
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // Simpan foto baru
        $user->profile_picture = $request->file('profile_picture')
            ->store('profile_pictures', 'public');
        $user->save();

        return redirect()->route('profil.edit')
            ->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function destroy()
    {
        $user = Auth::user();

        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $user->profile_picture = null;
            $user->save();
        }

        return redirect()->route('profil.edit')
            ->with('success', 'Foto profil berhasil dihapus!');
    }
}
