<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\FitnessClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{

    public function reserve(Request $request, $classId)
    {
        return DB::transaction(function () use ($request, $classId) {
            // 1. Buscamos la clase y bloqueamos la fila para otros procesos
            $class = FitnessClass::where('id', $classId)
                ->lockForUpdate()
                ->first();

            // 2. Verificamos si hay cupo
            if ($class->current_enrolled >= $class->max_capacity) {
                return response()->json(['error' => 'Clase llena'], 422);
            }

            // 3. Registramos la reserva
            Booking::create([
                'user_id' => $request->user()->id,
                'fitness_class_id' => $class->id
            ]);

            // 4. Actualizamos el contador
            $class->increment('current_enrolled');

            return response()->json(['message' => '¡Reserva exitosa!']);
        });
    }
}
