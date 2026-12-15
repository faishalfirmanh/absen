<?php

namespace App\Support;

use Carbon\Carbon;

class JadwalAbsen
{
    // Jendela pengingat (menit) terhadap jam shif
    const CHECK_IN_SEBELUM = 15;
    const CHECK_IN_SESUDAH = 5;
    const CHECK_OUT_SEBELUM = 3;
    const CHECK_OUT_SESUDAH = 5;

    /** Ubah data shif (array / model) menjadi jadwal untuk aplikasi. */
    public static function fromShif($shif): ?array
    {
        if (!$shif) {
            return null;
        }

        $start = data_get($shif, 'start_time');
        $end = data_get($shif, 'end_time');

        if (!$start || !$end) {
            return null;
        }

        return [
            'shif_id' => data_get($shif, 'id'),
            'shif_name' => data_get($shif, 'shif_name'),
            'start_time' => $start,
            'end_time' => $end,
            'check_in_sebelum_menit' => self::CHECK_IN_SEBELUM,
            'check_in_sesudah_menit' => self::CHECK_IN_SESUDAH,
            'check_out_sebelum_menit' => self::CHECK_OUT_SEBELUM,
            'check_out_sesudah_menit' => self::CHECK_OUT_SESUDAH,
        ];
    }

    /** Jendela waktu (Carbon, WIB) pada tanggal tertentu. */
    public static function jendela(array $jadwal, string $tanggal): array
    {
        $tz = 'Asia/Jakarta';
        $masuk = Carbon::parse($tanggal . ' ' . $jadwal['start_time'], $tz);
        $pulang = Carbon::parse($tanggal . ' ' . $jadwal['end_time'], $tz);

        return [
            'check_in' => [
                $masuk->copy()->subMinutes($jadwal['check_in_sebelum_menit']),
                $masuk->copy()->addMinutes($jadwal['check_in_sesudah_menit']),
            ],
            'check_out' => [
                $pulang->copy()->subMinutes($jadwal['check_out_sebelum_menit']),
                $pulang->copy()->addMinutes($jadwal['check_out_sesudah_menit']),
            ],
        ];
    }
}