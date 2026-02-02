<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IotController extends Controller
{
    public function store(Request $request)
    {
        $suhu = $request->input('suhu');
        $kelembapan = $request->input('kelembapan');
        $gas = $request->input('gas_analog');

        // ❗ VALIDASI WAJIB
        if ($suhu === null || $kelembapan === null || $gas === null) {
            return response()->json([
                'ok' => false,
                'message' => 'Data tidak lengkap'
            ], 400);
        }

        $statusSuhu = $suhu >= 32.3 ? 'BAHAYA' : 'AMAN';
        $statusGas = $gas >= 250 ? 'BAHAYA' : 'AMAN';

        DB::table('iot_logs')->insert([
            'suhu' => (float) $suhu,
            'kelembapan' => (float) $kelembapan,
            'gas_analog' => (int) $gas,
            'status_suhu' => $statusSuhu,
            'status_gas' => $statusGas,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }


    public function latest()
    {
        $data = DB::table('iot_logs')
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json($data);
    }
}
