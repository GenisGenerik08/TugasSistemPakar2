<?php

namespace App\Http\Controllers;

use App\Models\Jawaban;
use App\Models\Kategori;
use App\Models\Konsultasi;
use App\Models\Laptop;
use App\Models\Pertanyaan;
use App\Models\AturanKategori;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function form()
    {
        $pertanyaan = Pertanyaan::all();
        return view('konsultasi.form', compact('pertanyaan'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'nullable|string|max:255',
            'jawaban' => 'required|array',
        ]);

        $konsultasi = Konsultasi::create([
            'nama_pengguna' => $request->input('nama_pengguna'),
        ]);

        foreach ($request->input('jawaban') as $pertanyaanId => $pilihan) {
            $cfUser = $this->mapPilihanKeCf($pilihan);

            Jawaban::create([
                'konsultasi_id' => $konsultasi->id,
                'pertanyaan_id' => $pertanyaanId,
                'pilihan' => $pilihan,
                'cf_user' => $cfUser,
            ]);
        }

        $konsultasi->load('jawaban.pertanyaan');

        $cfKategori = $this->hitungCfKategori($konsultasi);

        arsort($cfKategori);
        $kategoriHasilId = array_key_first($cfKategori);
        $cfHasil = $cfKategori[$kategoriHasilId];

        $konsultasi->update([
            'kategori_hasil_id' => $kategoriHasilId,
            'cf_hasil' => $cfHasil,
        ]);

        return redirect()->route('konsultasi.hasil', $konsultasi->id);
    }

    public function hasil(Konsultasi $konsultasi)
    {
        $konsultasi->load('kategoriHasil');

        if (!$konsultasi->kategori_hasil_id) {
            abort(404);
        }

        $skorLaptop = $this->hitungCfLaptop($konsultasi->kategori_hasil_id);

        $laptops = Laptop::whereIn('id', array_keys($skorLaptop))->get()
            ->sortByDesc(function ($laptop) use ($skorLaptop) {
                return $skorLaptop[$laptop->id];
            });


        return view('konsultasi.hasil', [
            'konsultasi' => $konsultasi,
            'laptops' => $laptops,
            'skorLaptop' => $skorLaptop,
        ]);
    }

    protected function mapPilihanKeCf(string $pilihan): float
    {
        return match ($pilihan) {
            'sts' => 0.0,
            'ts' => 0.25,
            'r' => 0.5,
            's' => 0.75,
            'ss' => 1.0,
            default => 0.0,
        };
    }

    protected function gabungCf(float $cf1, float $cf2): float
    {
        return $cf1 + $cf2 * (1 - $cf1);
    }

    protected function hitungCfKategori(Konsultasi $konsultasi): array
    {
        $kategoriList = Kategori::all();
        $hasil = [];

        foreach ($kategoriList as $kategori) {
            $cfList = [];

            foreach ($konsultasi->jawaban as $jawaban) {
                $pertanyaan = $jawaban->pertanyaan;

                $relasi = $pertanyaan->kategori()
                    ->where('kategori_id', $kategori->id)
                    ->first();

                if (!$relasi) {
                    continue;
                }

                $cfPakar = (float) $relasi->pivot->cf_pakar;
                $cfUser = (float) $jawaban->cf_user;

                $cfEvidence = $cfUser * $cfPakar;

                if ($cfEvidence > 0) {
                    $cfList[] = $cfEvidence;
                }
            }

            if (empty($cfList)) {
                $hasil[$kategori->id] = 0.0;
                continue;
            }

            $cfGabung = array_shift($cfList);

            foreach ($cfList as $cf) {
                $cfGabung = $this->gabungCf($cfGabung, $cf);
            }

            $hasil[$kategori->id] = $cfGabung;
        }

        return $hasil;
    }

    protected function hitungCfLaptop(int $kategoriId): array
    {
        $aturan = AturanKategori::where('kategori_id', $kategoriId)->get();
        $laptops = Laptop::all();
        $skor = [];

        foreach ($laptops as $laptop) {
            $cfList = [];

            foreach ($aturan as $rule) {
                $atribut = $rule->atribut;
                $operator = $rule->operator;
                $nilai = $rule->nilai;
                $cfNilai = (float) $rule->cf_nilai;

                $aktual = $laptop->{$atribut} ?? null;

                if ($aktual === null) {
                    continue;
                }

                $cocok = false;

                switch ($operator) {
                    case '=':
                        $cocok = ($aktual == $nilai);
                        break;
                    case '>=':
                        $cocok = ((float) $aktual >= (float) $nilai);
                        break;
                    case '<=':
                        $cocok = ((float) $aktual <= (float) $nilai);
                        break;
                    case 'contains':
                        $cocok = str_contains(strtolower((string) $aktual), strtolower((string) $nilai));
                        break;
                }

                if ($cocok) {
                    $cfList[] = $cfNilai;
                }
            }

            if (empty($cfList)) {
                $skor[$laptop->id] = 0.0;
                continue;
            }

            $cfGabung = array_shift($cfList);

            foreach ($cfList as $c) {
                $cfGabung = $this->gabungCf($cfGabung, $c);
            }

            $skor[$laptop->id] = $cfGabung;
        }

        return $skor;
    }
}
