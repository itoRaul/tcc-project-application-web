<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Reading;
use App\Models\Alert;

class ApiController extends Controller
{

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mac_address'   => 'required|string|max:17',
            'weevil_count'  => 'required|integer|min:0',
            'battery_level' => 'required|numeric|min:0|max:100',
            'rssi'          => 'nullable|integer',
        ]);

        $device = Device::where('mac_address', $validated['mac_address'])->first();

        if (!$device) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Dispositivo não cadastrado no banco de dados.',
            ], 404);
        }

        $reading = Reading::create([
            'device_id'     => $device->id,
            'weevil_count'  => $validated['weevil_count'],
            'battery_level' => $validated['battery_level'],
            'rssi'          => $validated['rssi'] ?? null,
            'read_at'       => now(),
        ]);

        if ($validated['weevil_count'] >= 10) {
            Alert::create([
                'device_id'   => $device->id,
                'alert_type'  => 'HIGH_INFESTATION',
                'message'     => "Infestação crítica detectada na {$device->name}: {$validated['weevil_count']} bicudos.",
                'is_resolved' => false,
            ]);
        }

        if ($validated['battery_level'] <= 20.0) {
            Alert::create([
                'device_id'   => $device->id,
                'alert_type'  => 'LOW_BATTERY',
                'message'     => "Bateria baixa na {$device->name}: carga restante de {$validated['battery_level']}%.",
                'is_resolved' => false,
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Leitura salva com sucesso!',
            'data'    => $reading,
        ], 201);
    }
}