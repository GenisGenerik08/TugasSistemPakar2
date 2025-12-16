@extends('layouts.app')

@section('content')
<style>
/* (style kamu TIDAK aku ubah, sudah bagus) */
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

                    @foreach($pertanyaan as $index => $p)
                        <div class="question-card mb-4">
                            <div class="option-title">
                                {{ $index + 1 }}. {{ $p->pertanyaan }}
                            </div>

                            <div class="option-group">

                                <div class="option-item">
                                    <input type="radio"
                                           name="jawaban[{{ $p->id_pertanyaan }}]"
                                           id="sts{{ $p->id_pertanyaan }}"
                                           value="sts"
                                           required>
                                    <label for="sts{{ $p->id_pertanyaan }}">Sangat Tidak Setuju</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio"
                                           name="jawaban[{{ $p->id_pertanyaan }}]"
                                           id="tt{{ $p->id_pertanyaan }}"
                                           value="tt">
                                    <label for="tt{{ $p->id_pertanyaan }}">Tidak Setuju</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio"
                                           name="jawaban[{{ $p->id_pertanyaan }}]"
                                           id="n{{ $p->id_pertanyaan }}"
                                           value="n">
                                    <label for="n{{ $p->id_pertanyaan }}">Netral</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio"
                                           name="jawaban[{{ $p->id_pertanyaan }}]"
                                           id="s{{ $p->id_pertanyaan }}"
                                           value="s">
                                    <label for="s{{ $p->id_pertanyaan }}">Setuju</label>
                                </div>

                                <div class="option-item">
                                    <input type="radio"
                                           name="jawaban[{{ $p->id_pertanyaan }}]"
                                           id="ss{{ $p->id_pertanyaan }}"
                                           value="ss">
                                    <label for="ss{{ $p->id_pertanyaan }}">Sangat Setuju</label>
                                </div>

                            </div>
                        </div>
                    @endforeach

                    <div class="text-end">
                        <button class="btn btn-lg btn-primary px-5 py-2">
                            Lihat Hasil Konsultasi
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection
