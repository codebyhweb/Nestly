<?php

namespace app\controllers;

use core\Controller;
use core\Request;
use app\models\LocationCity;
use app\models\LocationAxis;

class LocationController extends Controller
{
    public function cities(Request $request)
    {
        $stateId = $request->getBody()['state_id'] ?? null;
        if (!$stateId) {
            return json_encode([]);
        }

        $cities = LocationCity::getAll(['state_id' => $stateId]);
        return json_encode($cities);
    }

    public function axes(Request $request)
    {
        $cityId = $request->getBody()['city_id'] ?? null;
        if (!$cityId) {
            return json_encode([]);
        }

        $axes = LocationAxis::getAll(['city_id' => $cityId]);
        return json_encode($axes);
    }
}
