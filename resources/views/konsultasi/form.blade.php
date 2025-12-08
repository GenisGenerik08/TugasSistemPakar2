@extends('layouts.app')

@section('content')
<style>
    .question-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: 0.25s ease;
    }
    .question-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(0,0,0,0.12);
    }
    .option-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
    }
    .option-item input {
        display: none;
    }
    .option-item label {
        padding: 10px 16px;
        border-radius: 10px;
        border: 2px solid #8b95ff;
        cursor: pointer;
        font-weight: 500;
        transition: 0.25s;
        background: #f8f9ff;
        color: #363d73;
        user-select: none;
    }
    .option-item label:hover {
        background: #e2e6ff;
    }
    .option-item input:checked + label {
        background: linear-gradient(135deg, #6576ff, #9d6bff);
        border-color: transparent;
        color: white;
        box-shadow: 0 4px 15px rgba(122, 89, 255, 0.35);
        transform: translateY(-2px);
    }
    .option-title {
        font-size: 15px;
        font-weight: 600;
        color: #474f8f;
        margin-bottom: 6px;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Konsultasi Kebutuhan Laptop</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('konsultasi.submit') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama (opsional)</label>
                        <input type="text" name="nama_pengguna" class="form-control form-control-lg"
                               placeholder="Masukkan nama Anda">
                    </div>

                    @foreach($pertanyaan as $index => $p)
                        <div class="question-card mb-4">
                            <div class="option-title">
                                {{ $index + 1 }}. {{ $p->teks }}
                            </div>

                            <div class="option-group">

                                <div class="option-item">
                                    <input type="radio" name="jawaban[{{ $p->id }}]" id="sts{{ $p->id }}" value="sts" required>
                                    <label for="sts{{ $p->id }}">Sangat Tidak Setuju</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio" name="jawaban[{{ $p->id }}]" id="ts{{ $p->id }}" value="ts">
                                    <label for="ts{{ $p->id }}">Tidak Setuju</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio" name="jawaban[{{ $p->id }}]" id="r{{ $p->id }}" value="r">
                                    <label for="r{{ $p->id }}">Ragu</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio" name="jawaban[{{ $p->id }}]" id="s{{ $p->id }}" value="s">
                                    <label for="s{{ $p->id }}">Setuju</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio" name="jawaban[{{ $p->id }}]" id="ss{{ $p->id }}" value="ss">
                                    <label for="ss{{ $p->id }}">Sangat Setuju</label>
                                </div>

                            </div>
                        </div>
                    @endforeach

                    <div class="text-end">
                        <button class="btn btn-lg btn-primary px-5 py-2 shadow-sm" type="submit">
                            Lihat Rekomendasi
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection
