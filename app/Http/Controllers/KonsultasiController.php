<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pertanyaan;
use App\Models\Kebutuhan;
use App\Models\Hasil;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonsultasiController extends Controller
{
    /* ================= FORM ================= */
    public function form()
    {
        $pertanyaan = Pertanyaan::all();
        return view('konsultasi.form', compact('pertanyaan'));
    }

    /* ================= SUBMIT ================= */
    public function submit(Request $request)
    {
        $request->validate([
            'jawaban'   => 'required|array',
            'jawaban.*' => 'required|string',
        ]);

        $kategoriList = Kategori::all();
        $cfKategori = [];

        foreach ($kategoriList as $kategori) {
            $cfList = [];

            foreach ($request->jawaban as $idPertanyaan => $pilihan) {

                $rule = Kebutuhan::where('id_pertanyaan', $idPertanyaan)
                    ->where('id_kategori', $kategori->id_kategori)
                    ->first();

                if (!$rule) continue;

                $cfUser  = $this->mapPilihanKeCf($pilihan);
                $cfPakar = $rule->nilaicf;
                $cfHasil = $cfUser * $cfPakar;

                if ($cfHasil > 0) {
                    $cfList[] = $cfHasil;
                }
            }

            if (empty($cfList)) {
                $cfKategori[$kategori->id_kategori] = 0;
                continue;
            }

            $cfGabung = array_shift($cfList);
            foreach ($cfList as $cf) {
                $cfGabung = $this->gabungCf($cfGabung, $cf);
            }

            $cfKategori[$kategori->id_kategori] = $cfGabung;
        }

        arsort($cfKategori);

        $idKategoriTerpilih = array_key_first($cfKategori);
        $nilaiAkhir = $cfKategori[$idKategoriTerpilih];

        $hasil = DB::transaction(function () use ($request, $idKategoriTerpilih, $nilaiAkhir) {

            $hasil = Hasil::create([
                'id_kategori' => $idKategoriTerpilih,
                'nilai_akhir' => $nilaiAkhir,
                'tanggal'     => now(),
            ]);

            foreach ($request->jawaban as $idPertanyaan => $pilihan) {

                $rule = Kebutuhan::where('id_pertanyaan', $idPertanyaan)
                    ->where('id_kategori', $idKategoriTerpilih)
                    ->first();

                if (!$rule) continue;

                Nilai::create([
                    'id_pertanyaan' => $idPertanyaan,
                    'id_kategori'   => $idKategoriTerpilih,
                    'id_hasil'      => $hasil->id_hasil,
                    'nilai'         => $this->mapPilihanKeCf($pilihan) * $rule->nilaicf,
                ]);
            }

            return $hasil;
        });

        return redirect()->route('konsultasi.hasil', $hasil->id_hasil);
    }

    /* ================= HASIL ================= */
    public function hasil($id)
    {
        $hasil = Hasil::with(['kategori', 'nilai.pertanyaan'])
            ->findOrFail($id);

        return view('konsultasi.hasil', compact('hasil'));
    }

    /* ================= UTIL ================= */
    protected function mapPilihanKeCf($p)
    {
        return match ($p) {
            'sts' => 0.1,
            'tt'  => 0.3,
            'n'   => 0.5,
            's'   => 0.7,
            'ss'  => 0.9,
            default => 0,
        };
    }

    protected function gabungCf($cf1, $cf2)
    {
        return $cf1 + $cf2 * (1 - $cf1);
    }
}
