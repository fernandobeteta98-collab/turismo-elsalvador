<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;

class Lugar
{
    public static function all()
    {
        // Intenta leer desde storage/app/lugares.json o storage/app/private/lugares.json
        if (Storage::exists('lugares.json')) {
            $json = Storage::get('lugares.json');
        } elseif (Storage::exists('private/lugares.json')) {
            $json = Storage::get('private/lugares.json');
        } else {
            // Si no encuentra el archivo, usa estos datos por defecto
            return [
                [
                    "id" => 1,
                    "titulo" => "El Boquerón",
                    "departamento" => "San Salvador",
                    "categoria" => "Naturaleza",
                    "precio" => 2.00,
                    "descripcion" => "Un imponente cráter volcánico ubicado a pocos minutos de la capital."
                ],
                [
                    "id" => 2,
                    "titulo" => "Playa El Tunco",
                    "departamento" => "La Libertad",
                    "categoria" => "Playa / Surf",
                    "precio" => 0.00,
                    "descripcion" => "Famosa por sus olas para el surf, vida nocturna y atardeceres espectaculares."
                ],
                [
                    "id" => 3,
                    "titulo" => "Ruta de las Flores",
                    "departamento" => "Ahuachapán / Sonsonate",
                    "categoria" => "Cultura y Gastronomía",
                    "precio" => 0.00,
                    "descripcion" => "Recorrido pintoresco por pueblos coloniales, cafetaleros y gastronomía local."
                ]
            ];
        }

        return json_decode($json, true) ?? [];
    }

    public static function find($id)
    {
        $lugares = self::all();
        foreach ($lugares as $lugar) {
            if ($lugar['id'] == $id) {
                return $lugar;
            }
        }
        return null;
    }
}