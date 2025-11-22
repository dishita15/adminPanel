<?php

namespace App\Controllers;

class Dashboard extends BaseController
{


    public function index()
    {

        $data = [
            'title' => 'Dashboard',
            '_view_files' => [
                'pages/dashboard'
            ],
            // 'page' => 'dashboard',
            'sales_overview' => $this->getSalesData(),
            'yearly_breakup' => 36358,
            'monthly_earnings' => 3,
            'transactions' => $this->getRecentTransactions()
        ];

        // return view('pages/dashboard', $data);
        return view('/layouts/main', $data);
    }

    public function samplePage()
    {
        $data = [
            'title' => 'Sample Page',
            'page' => 'sample-page'
        ];

        return view('pages/sample_page', $data);
    }

    private function getSalesData()
    {
        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'values' => [35000, 42000, 38000, 45000, 40000, 48000]
        ];
    }

    private function getRecentTransactions()
    {
        return [
            ['time' => '09:30', 'desc' => 'Payment received from John Doe of $385.90', 'type' => 'primary'],
            ['time' => '10:00 am', 'desc' => 'New sale recorded', 'reference' => 'ML-3467', 'type' => 'info'],
            ['time' => '12:00 am', 'desc' => 'Payment was made of $64.95 to Michael', 'type' => 'success'],
            ['time' => '09:30 am', 'desc' => 'New sale recorded', 'reference' => 'ML-3467', 'type' => 'warning'],
            ['time' => '09:30 am', 'desc' => 'New arrival recorded', 'type' => 'danger']
        ];
    }
}
