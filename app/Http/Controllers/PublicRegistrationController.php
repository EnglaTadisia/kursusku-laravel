<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    /**
     * Menampilkan halaman pendaftaran publik.
     * Visitor tidak perlu login.
     */
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('public-registration', compact('courses'));
    }

    /**
     * Memproses pendaftaran peserta.
     */
    public function store(Request $request)
    {
        // Validasi data dari form
        $validated = $request->validate([
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')
                    ->where('status', 'open'),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:120',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',

            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 120 karakter.',

            'phone.max' => 'Nomor HP maksimal 20 karakter.',

            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photoPath = null;
        $oldPhotoPath = null;

        try {

            DB::transaction(function () use (
                $validated,
                $request,
                &$photoPath,
                &$oldPhotoPath
            ) {

                // Pastikan kursus masih tersedia
                $course = Course::where('id', $validated['course_id'])
                    ->where('status', 'open')
                    ->lockForUpdate()
                    ->first();

                if (!$course) {
                    throw new \RuntimeException(
                        'Kursus tidak tersedia atau sudah ditutup.'
                    );
                }

                // Cari Participant berdasarkan email
                $participant = Participant::where(
                    'email',
                    $validated['email']
                )->first();

                // Jika email belum ada, buat Participant baru
                if (!$participant) {

                    $participant = Participant::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                    ]);
                }

                // Periksa apakah peserta sudah mendaftar kursus yang sama
                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )
                ->where(
                    'course_id',
                    $course->id
                )
                ->exists();

                if ($alreadyRegistered) {
                    throw new \RuntimeException(
                        'Email ini sudah terdaftar pada kursus tersebut.'
                    );
                }

                // Upload foto jika visitor mengirim foto
                if ($request->hasFile('photo')) {

                    $oldPhotoPath = $participant->photo_path;

                    $photoPath = $request->file('photo')
                        ->store('participants', 'public');

                    if (!$photoPath) {
                        throw new \RuntimeException(
                            'Foto gagal diunggah.'
                        );
                    }

                    $participant->photo_path = $photoPath;
                    $participant->save();
                }

                // Simpan data Enrollment
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);
            });

            // Hapus foto lama setelah transaksi berhasil
            if ($oldPhotoPath && $photoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
            }

            return redirect()
                ->route('public.registration.create')
                ->with(
                    'success',
                    'Pendaftaran berhasil! Terima kasih sudah mendaftar.'
                );

        } catch (\RuntimeException $e) {

            // Hapus foto baru jika pendaftaran gagal
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'registration' => $e->getMessage()
                ]);

        } catch (\Throwable $e) {

            // Hapus foto baru jika terjadi kesalahan
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            // Simpan detail error ke log Laravel
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'registration' =>
                        'Pendaftaran gagal. Silakan coba kembali. '
                        . 'Periksa konfigurasi database atau hubungi admin.'
                ]);
        }
    }
}
