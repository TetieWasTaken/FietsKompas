<?php

namespace App\Http\Controllers;

use App\Services\Pathfinder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PathfindingController extends Controller
{
    public function __invoke(Request $request, Pathfinder $router): JsonResponse
    {
        $input = $request->validate([
            'start.lat' => ['required', 'numeric', 'between:-90,90'],
            'start.lon' => ['required', 'numeric', 'between:-180,180'],
            'end.lat' => ['required', 'numeric', 'between:-90,90'],
            'end.lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $route = $router->route(
            (float) $input['start']['lat'],
            (float) $input['start']['lon'],
            (float) $input['end']['lat'],
            (float) $input['end']['lon'],
        );

        if ($route === null) {
            return response()->json([
                'message' => 'Geen route gevonden',
            ], 422);
        }

        return response()->json(['route' => $route]);
    }
}
