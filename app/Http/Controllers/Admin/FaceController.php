<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FaceEmbedding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FaceController extends Controller
{
    // Tampilkan halaman registrasi wajah
    public function register($id)
    {
        $pegawai = User::where('role', 'pegawai')->findOrFail($id);
        $hasFace = $pegawai->faceEmbedding()->exists();
        return view('admin.pegawai.register-face', compact('pegawai', 'hasFace'));
    }

    // Simpan deskriptor wajah
    public function store(Request $request, $id)
    {
        try {
            $request->validate([
                'descriptor' => 'required|array',
                'photo' => 'nullable|string',
            ]);

            $pegawai = User::where('role', 'pegawai')->findOrFail($id);

            // Hapus data & foto lama jika ada
            if ($pegawai->faceEmbedding) {
                if ($pegawai->faceEmbedding->photo_path) {
                    Storage::disk('public')->delete($pegawai->faceEmbedding->photo_path);
                }
                $pegawai->faceEmbedding->delete();
            }

            $photoPath = null;

            if ($request->filled('photo')) {
                // photo dikirim sebagai base64 data URL: "data:image/jpeg;base64,xxxxx"
                $photoData = $request->photo;
                if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $matches)) {
                    $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                    $base64 = substr($photoData, strpos($photoData, ',') + 1);
                    $imageContent = base64_decode($base64);

                    $filename = 'face_' . $pegawai->id . '_' . time() . '.' . $extension;
                    Storage::disk('public')->put('profile_photos/' . $filename, $imageContent);
                    $photoPath = 'profile_photos/' . $filename;
                }
            }

            FaceEmbedding::create([
                'user_id' => $pegawai->id,
                'descriptor' => $request->descriptor,
                'photo_path' => $photoPath,
            ]);

            return response()->json([
                'message' => 'Wajah berhasil didaftarkan!'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Hapus data wajah
    public function destroy($id)
    {
        try {
            $pegawai = User::where('role', 'pegawai')->findOrFail($id);
            if ($pegawai->faceEmbedding) {
                if ($pegawai->faceEmbedding->photo_path) {
                    Storage::disk('public')->delete($pegawai->faceEmbedding->photo_path);
                }
                $pegawai->faceEmbedding->delete();
            }
            return redirect()->back()->with('success', 'Data wajah berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal hapus data: ' . $e->getMessage());
        }
    }
}