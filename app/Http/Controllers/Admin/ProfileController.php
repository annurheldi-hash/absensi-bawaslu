<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
              return view('admin.profile.index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique(User::class, 'email')->ignore($user->id)],
            'foto_profil_crop' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->filled('foto_profil_crop')) {
            $data = $request->foto_profil_crop;

            if (!preg_match('/^data:image\/(png|jpeg|webp);base64,/', $data, $m)) {
                return back()
                    ->withErrors(['foto_profil_crop' => 'Format foto tidak valid.'])
                    ->withInput($request->except('foto_profil_crop'));
            }

            $binary = base64_decode(substr($data, strpos($data, ',') + 1), true);

            if ($binary === false || strlen($binary) > 2 * 1024 * 1024 || @getimagesizefromstring($binary) === false) {
                return back()
                    ->withErrors(['foto_profil_crop' => 'Foto tidak valid atau lebih dari 2MB.'])
                    ->withInput($request->except('foto_profil_crop'));
            }

            $path = 'profile_photos/' . Str::random(40) . '.' . ($m[1] === 'jpeg' ? 'jpg' : $m[1]);

            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            Storage::disk('public')->put($path, $binary);
            $user->foto_profil = $path;
        }

        $user->save();

        return redirect()->route('admin.profile.index')
                ->with('success', 'Profil admin berhasil diperbarui!');
    }
}