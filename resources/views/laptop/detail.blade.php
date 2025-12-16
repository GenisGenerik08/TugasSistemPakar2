@extends('layouts.app')

@section('content')
    <!-- <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Detail Laptop</h4>
                    </div>

                    <div class="card-body">

                        <h5 class="fw-bold">{{ $laptop->merek }} {{ $laptop->model }}</h5>

                        <table class="table mt-3">
                            <tr>
                                <th>Merek</th>
                                <td>{{ $laptop->merek }}</td>
                            </tr>
                            <tr>
                                <th>Model</th>
                                <td>{{ $laptop->model }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>Rp {{ number_format($laptop->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>CPU</th>
                                <td>{{ $laptop->cpu_merek }} {{ $laptop->cpu_tier }}</td>
                            </tr>
                            <tr>
                                <th>RAM</th>
                                <td>{{ $laptop->ram }} GB</td>
                            </tr>
                            <tr>
                                <th>Penyimpanan</th>
                                <td>{{ $laptop->penyimpanan_jenis }} {{ $laptop->penyimpanan_kapasitas }} GB</td>
                            </tr>
                            <tr>
                                <th>GPU</th>
                                <td>{{ $laptop->gpu_jenis }}</td>
                            </tr>
                        </table>

                        <div class="mt-3">
                            <a href="{{ route('konsultasi.hasil', $konsultasiId) }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
@endsection