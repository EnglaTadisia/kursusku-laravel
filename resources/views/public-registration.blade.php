@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')

<style>
    .registration-wrapper {
        max-width: 750px;
        margin: 30px auto;
    }

    .registration-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        border: 1px solid #f5dce9;
        box-shadow: 0 5px 20px rgba(200,70,130,.08);
    }

    .registration-title {
        color: #35283a;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .registration-title span {
        color: #df3190;
    }

    .registration-subtitle {
        color: #888;
        margin-bottom: 25px;
    }

    .registration-card label {
        color: #a82b6d;
        font-weight: 650;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .registration-card .form-control,
    .registration-card .form-select {
        border: 1px solid #efc6dc;
        border-radius: 8px;
        padding: 11px 13px;
    }

    .registration-card .form-control:focus,
    .registration-card .form-select:focus {
        border-color: #df3190;
        box-shadow: 0 0 0 3px rgba(223,49,144,.12);
    }

    .btn-register {
        background: #df3190;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px;
        width: 100%;
        font-weight: 700;
        margin-top: 10px;
        transition: .2s;
    }

    .btn-register:hover {
        background: #c91e7b;
        color: white;
    }

    .btn-register:disabled {
        opacity: .7;
        cursor: not-allowed;
    }

    .required-mark {
        color: red;
    }

    .field-error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    @media(max-width: 576px) {
        .registration-card {
            padding: 18px;
        }

        .registration-wrapper {
            margin: 15px auto;
        }
    }
</style>

<div class="registration-wrapper">

    <div class="registration-card">

        {{-- JUDUL --}}
        <h2 class="registration-title">
            Pendaftaran <span>Kursus</span>
        </h2>

        <p class="registration-subtitle">
            Silakan lengkapi formulir untuk mendaftar kursus.
            Tidak perlu login untuk melakukan pendaftaran.
        </p>


        {{-- NOTIFIKASI BERHASIL --}}
        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">
                <strong>Berhasil!</strong>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>

        @endif


        {{-- NOTIFIKASI ERROR --}}
        @if($errors->has('registration'))

            <div class="alert alert-danger">
                <strong>Pendaftaran gagal!</strong>

                {{ $errors->first('registration') }}
            </div>

        @endif


        {{-- FORM PENDAFTARAN --}}
        <form action="{{ route('public.registration.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf


            {{-- PILIH KURSUS --}}
            <div class="mb-3">

                <label>
                    Pilih Kursus
                    <span class="required-mark">*</span>
                </label>

                <select name="course_id"
                        class="form-select @error('course_id') is-invalid @enderror"
                        required>

                    <option value="">
                        -- Pilih Kursus --
                    </option>

                    @forelse($courses as $course)

                        <option value="{{ $course->id }}"
                            @selected(old('course_id') == $course->id)>

                            {{ $course->name }} - {{ $course->code }}

                        </option>

                    @empty

                        <option value="" disabled>
                            Belum ada kursus yang tersedia
                        </option>

                    @endforelse

                </select>

                @error('course_id')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>


            {{-- NAMA LENGKAP --}}
            <div class="mb-3">

                <label>
                    Nama Lengkap
                    <span class="required-mark">*</span>
                </label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       maxlength="100"
                       required>

                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>


            {{-- EMAIL --}}
            <div class="mb-3">

                <label>
                    Email
                    <span class="required-mark">*</span>
                </label>

                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       maxlength="120"
                       required>

                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>


            {{-- NOMOR HP --}}
            <div class="mb-3">

                <label>Nomor HP</label>

                <input type="tel"
                       name="phone"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}"
                       placeholder="08xxxxxxxxxx"
                       maxlength="20">

                @error('phone')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>


            {{-- FOTO PESERTA --}}
            <div class="mb-3">

                <label>Foto Peserta</label>

                <input type="file"
                       name="photo"
                       class="form-control @error('photo') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP.
                    Maksimal 2 MB.
                </small>

                @error('photo')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>


            {{-- TOMBOL DAFTAR --}}
            <button type="submit" class="btn-register">

                Daftar Sekarang

            </button>

        </form>

    </div>

</div>

@endsection
