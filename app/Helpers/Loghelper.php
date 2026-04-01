<?php

namespace App\Helpers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class LogHelper
{
    public static function catat($aktivitas, $tipe): void
    {
        try {

            LogAktivitas::create([
                'user_id'    => Auth::check() ? Auth::id() : null,
                'aktivitas'  => $aktivitas,
                'tipe'       => $tipe,
                'ip_address' => request()->ip() ?? null,
                'user_agent' => request()->header('User-Agent') ?? null,
            ]);

        } catch (\Exception $e) {
            // Supaya kalau log gagal, sistem tidak ikut error
        }
    }
}