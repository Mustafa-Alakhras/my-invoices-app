<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $sum = Invoice::sum('total');
        $count = Invoice::count();
        $sumunpaid = Invoice::where('value_status', 2)->sum('total');
        $countunpaid = Invoice::where('value_status', 2)->count();
        $sumpaid = Invoice::where('value_status', 1)->sum('total');
        $countpaid = Invoice::where('value_status', 1)->count();
        $sumpartialpaid = Invoice::where('value_status', 3)->sum('total');
        $countpartialpaid = Invoice::where('value_status', 3)->count();

        if ($countunpaid == 0) {
            $countunpaidp = 0;
        } else {
            $countunpaidp = $countunpaid / $count * 100;
        }
        if ($countpaid == 0) {
            $countpaidp = 0;
        } else {
            $countpaidp = $countpaid / $count * 100;
        }
        if ($countpartialpaid == 0) {
            $countpartialpaidp = 0;
        } else {
            $countpartialpaidp = $countpartialpaid / $count * 100;
        }
        $chartpie = Chartjs::build()
            ->name('pieChartTest')
            ->type('pie')
            ->size(['width' => 400, 'height' => 385])
            ->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة', 'الفواتير المدفوعة جزئيا'])
            ->datasets([
                [
                    'backgroundColor' => ['#ec5858', '#81b214', '#ff9642'],
                    'data' => [$countunpaidp, $countpaidp, $countpartialpaidp]
                ]
            ])
            ->options([]);
        $chartbar = Chartjs::build()
            ->name('barChartTest')
            ->type('bar')
            ->size(['width' => 400, 'height' => 250])
            ->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة', 'الفواتير المدفوعة جزئياً'])
            ->datasets([
                [
                    "label" => "الفواتير الغير المدفوعة",
                    'backgroundColor' => '#ec5858',
                    'data' => [$countunpaidp, null, null],
                ],
                [
                    "label" => "الفواتير المدفوعة",
                    'backgroundColor' => '#81b214',
                    'data' => [null, $countpaidp, null],
                ],
                [
                    "label" => "الفواتير المدفوعة جزئياً",
                    'backgroundColor' => '#ff9642',
                    'data' => [null, null, $countpartialpaidp],
                ]
            ])
            ->options([
                'legend' => [
                    'labels' => [
                        'margin' => [25]
                    ]
                ],
                "scales" => [
                    'x' => [
                        'stacked' => true,
                    ],
                    "y" => [
                        'stacked' => true,
                        "beginAtZero" => true,
                    ],
                    "xAxes" => [
                        ['stacked' => true,]
                    ],
                    "yAxes" => [
                        "ticks" => ["beginAtZero" => true]
                    ],
                ]
            ]);
        return view('home', compact('sum', 'count', 'sumunpaid', 'countunpaid', 'sumpaid', 'countpaid', 'sumpartialpaid', 'countpartialpaid', 'chartpie', 'chartbar'));
    }
}
