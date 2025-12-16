@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">

            <!-- Informasi Hasil -->
            <div class="card shadow-sm mb-5">
                <div class="card-body">
                    <h2 class="h4 fw-bold mb-4">Hasil Konsultasi</h2>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border border-primary-subtle">
                                <p class="text-muted small mb-1">Kategori Kebutuhan</p>
                                <p class="fw-semibold text-primary mb-0">
                                    {{ $hasil->kategori->nama }}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border border-success-subtle">
                                <p class="text-muted small mb-1">Nilai CF Akhir</p>
                                <p class="fw-semibold text-success mb-0">
                                    {{ number_format($hasil->nilai_akhir, 3) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Nilai -->
            <div class="card shadow-sm mb-5">
                <div class="card-body">
                    <h3 class="h6 fw-bold mb-3">Detail Perhitungan</h3>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Pertanyaan</th>
                                    <th class="text-center">Nilai CF</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hasil->nilai as $n)
                                    <tr>
                                        <td>{{ $n->pertanyaan->pertanyaan }}</td>
                                        <td class="text-center">
                                            {{ number_format($n->nilai, 3) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Konsultasi Ulang -->
            <div class="text-end">
                <a href="{{ route('konsultasi.form') }}"
                   class="btn btn-outline-secondary btn-sm">
                    Konsultasi Ulang
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
