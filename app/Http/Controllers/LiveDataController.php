<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class LiveDataController extends Controller
{
    public function index()
    {
        $temperatureData = [];
        for ($i = 0; $i < 24; $i++) {
            $temperatureData[] = rand(5, 15);
        }

        $humidityData = [];
        for ($i = 0; $i < 24; $i++) {
            $humidityData[] = rand(60, 90);
        }

        $chart = new Chart;

        $chart->dataset('Temperature', 'line', $temperatureData)
            ->color('#ff6347')
            ->backgroundColor('rgba(255, 99, 132, 0.2)')
            ->fill(true);

        $chart->dataset('Humidity', 'line', $humidityData)
            ->color('#1e90ff')
            ->backgroundColor('rgba(30, 144, 255, 0.2)')
            ->fill(true);

        return view('live-data', compact('temperatureData', 'humidityData'));
    }
}
