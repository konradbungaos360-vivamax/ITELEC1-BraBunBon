<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function index(): JsonResponse
    {
        // Retrieve accommodations and their categories.
        $accommodations = Accommodation::with('category')
            ->orderBy('id')
            ->get();

        // Format the public catalog information.
        $data = $accommodations->map(
            function (Accommodation $accommodation) {

                $category =
                    $accommodation->category?->name
                    ?? 'Uncategorized';

                $rentalUnit = match ($category) {

                    'Private Room' => 'Per room',

                    'Shared Bed Space' => 'Per bed space',

                    default => 'Per space',

                };

                return [

                    'id' =>
                        (int) $accommodation->id,

                    'name' =>
                        $accommodation->name,

                    'category' =>
                        $category,

                    'description' =>
                        $accommodation->description,

                    'rental_rate' =>
                        number_format(
                            $accommodation->rental_rate,
                            2,
                            '.',
                            ''
                        ),

                    'capacity' =>
                        (int) $accommodation->capacity,

                    'vacancies' =>
                        (int) $accommodation->vacancies,

                    'rental_unit' =>
                        $rentalUnit,

                    'available' =>
                        (int) $accommodation->vacancies > 0,

                ];

            }
        );

        // Return the catalog as a JSON response.
        return response()->json([

            'success' => true,

            'total' => $data->count(),

            'data' => $data->values(),

        ])->header('Cache-Control', 'no-store');
    }
}
