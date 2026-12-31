<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Inertia\Inertia;
use Inertia\Response;

class MapController extends Controller
{
    public function index(): Response
    {
        // 座標が入っている承認済みの建物だけを取得
        $buildings = Building::query()
            ->where('status', 'approved')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get([
                'id',
                'name',
                'address_line',
                'latitude',
                'longitude',
            ]);

        return Inertia::render('Map/Index', [
            'buildings' => $buildings,
        ]);
    }
}