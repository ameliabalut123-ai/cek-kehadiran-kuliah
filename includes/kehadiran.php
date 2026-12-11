<?php

/**
 * Menghitung kelayakan ikut UAS berdasarkan aturan kehadiran minimal 75%.
 *
 * Fungsi murni: tidak membaca $_POST dan tidak mencetak apa pun.
 *
 * @param mixed $total    Total pertemuan satu semester (1-32)
 * @param mixed $berjalan Pertemuan yang sudah berlangsung (0-total)
 * @param mixed $hadir    Pertemuan yang dihadiri (0-berjalan)
 * @return array{ok: bool, pesan: string, status: string, persen: float|null, min_hadir: int|null, sisa_absen: int|null}
 */
function cek_kelayakan_uas($total, $berjalan, $hadir)
{
    $hasil = [
        'ok'         => false,
        'pesan'      => '',
        'status'     => '',
        'persen'     => null,
        'min_hadir'  => null,
        'sisa_absen' => null,
    ];

    // Validasi: setiap masukan harus bilangan bulat.
    $masukan = ['total' => $total, 'berjalan' => $berjalan, 'hadir' => $hadir];
    foreach ($masukan as $kunci => $nilai) {
        if (is_int($nilai)) {
            continue;
        }
        if (is_string($nilai) && preg_match('/^\s*\d+\s*$/', $nilai) === 1) {
            $masukan[$kunci] = (int) trim($nilai);
            continue;
        }
        $masukan[$kunci] = null;
    }

    $total    = $masukan['total'];
    $berjalan = $masukan['berjalan'];
    $hadir    = $masukan['hadir'];

    if ($total === null || $total < 1 || $total > 32) {
        $hasil['pesan'] = 'Total pertemuan harus bilangan bulat antara 1 sampai 32.';
        return $hasil;
    }

    if ($berjalan === null || $berjalan < 0 || $berjalan > $total) {
        $hasil['pesan'] = 'Pertemuan yang sudah berlangsung harus bilangan bulat antara 0 sampai ' . $total . '.';
        return $hasil;
    }

    if ($hadir === null || $hadir < 0 || $hadir > $berjalan) {
        $hasil['pesan'] = 'Jumlah pertemuan yang dihadiri harus bilangan bulat antara 0 sampai ' . $berjalan . '.';
        return $hasil;
    }

    // Bilangan bulat: ceil(total * 0,75) = intdiv(total * 3 + 3, 4).
    $min_hadir  = intdiv($total * 3 + 3, 4);
    $maks_absen = $total - $min_hadir;
    $absen      = $berjalan - $hadir;
    $sisa_absen = $maks_absen - $absen;

    if ($sisa_absen < 0) {
        $status = 'tidak_layak';
    } elseif ($sisa_absen === 0) {
        $status = 'kritis';
    } elseif ($sisa_absen === 1) {
        $status = 'waspada';
    } else {
        $status = 'aman';
    }

    $persen = $berjalan === 0 ? 0.0 : round($hadir / $berjalan * 100, 1);

    $hasil['ok']         = true;
    $hasil['status']     = $status;
    $hasil['persen']     = $persen;
    $hasil['min_hadir']  = $min_hadir;
    $hasil['sisa_absen'] = $sisa_absen;

    return $hasil;
}
