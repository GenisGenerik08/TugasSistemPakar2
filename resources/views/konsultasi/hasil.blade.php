@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">

            <!-- Informasi Hasil Konsultasi -->
            <div class="card shadow-sm mb-5">
                <div class="card-body">
                    <h2 class="h4 fw-bold mb-4">Hasil Konsultasi</h2>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="p-3 bg-light rounded">
                                <p class="text-muted small mb-1">Nama Pengguna</p>
                                <p class="fw-semibold mb-0">{{ $konsultasi->nama_pengguna ?? 'Tidak diisi' }}</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-3 bg-light rounded border border-primary-subtle">
                                <p class="text-muted small mb-1">Kategori Kebutuhan</p>
                                <p class="fw-semibold text-primary mb-0">
                                    {{ $konsultasi->kategoriHasil?->nama ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-3 bg-light rounded border border-success-subtle">
                                <p class="text-muted small mb-1">Nilai CF Kategori</p>
                                <p class="fw-semibold text-success mb-0">
                                    {{ number_format($konsultasi->cf_hasil ?? 0, 3) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Laptop -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
                        <div>
                            <h3 class="h5 fw-bold mb-1">Rekomendasi Laptop</h3>
                            <p class="text-muted small mb-0">
                                Berdasarkan profil kebutuhan Anda, berikut beberapa laptop yang paling sesuai.
                            </p>
                        </div>
                    </div>

                    @if ($laptops->isEmpty())
                        <div class="text-center py-5">
                            <p class="text-muted">Tidak ada laptop yang cocok dengan preferensi Anda.</p>
                        </div>
                    @else
                        <div class="mt-3">
                            @foreach ($laptops as $laptop)
                                @php
                                    $skor = $skorLaptop[$laptop->id] ?? 0;
                                @endphp
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 p-4
                                            bg-white border rounded-3 mb-3"
                                     style="border: 1px solid rgba(0,0,0,.125);">
                                    <div class="grow min-width-0">
                                        <p class="text-primary fw-medium mb-1 small">
                                            Rekomendasi #{{ $loop->iteration }}
                                        </p>
                                        <h4 class="h6 fw-bold text-truncate mb-2">
                                            {{ $laptop->merek }} {{ $laptop->model }}
                                        </h4>
                                        <span class="badge bg-primary-subtle text-primary fw-medium small">
                                            Skor CF: {{ number_format($skor, 3) }}
                                        </span>
                                    </div>
                                    <a href="{{ route('laptop.detail', ['id' => $laptop->id, 'konsultasi' => $konsultasi->id]) }}"
                                       class="btn btn-sm btn-primary shrink-0">
                                        Lihat Detail
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Tombol Konsultasi Ulang -->
                    <div class="mt-5 pt-4 border-top">
                        <a href="{{ route('konsultasi.form') }}"
                           class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-arrow-repeat me-1" viewBox="0 0 16 16">
                                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-9.068 0H6.4a.25.25 0 0 1 .192.41l-1.966 2.36A.25.25 0 0 1 4.242 10H.31a.25.25 0 0 1-.192-.41L2.084 7.23A.25.25 0 0 1 2.276 7z"/>
                                <path d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.418A6 6 0 1 1 8 2v1z"/>
                            </svg>
                            Konsultasi Ulang
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
