@extends('layouts.app')

@section('title', 'Dashboard Operator')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-2">Dashboard Operator</h2>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm">
                <h5>Kelola Kursus</h5>
                <p>Kelola informasi dan data kursus.</p>
                <a href="{{ route('courses.index') }}"
                   class="btn btn-primary">Lihat Kursus</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm">
                <h5>Data Pendaftaran</h5>
                <p>Lihat data peserta yang mendaftar.</p>
                <a href="{{ route('enrollments.index') }}"
                   class="btn btn-primary">Lihat Pendaftaran</a>
            </div>
        </div>
    </div>
</div>
@endsection
