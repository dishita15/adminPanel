<?php

namespace App\Controllers;

class UI extends BaseController
{
    public function buttons()
    {
        $data = [
            'title' => 'Buttons',
            'page' => 'ui-buttons'
        ];

        return view('pages/ui/buttons', $data);
    }

    public function alerts()
    {
        $data = [
            'title' => 'Alerts',
            'page' => 'ui-alerts'
        ];

        return view('pages/ui/alerts', $data);
    }

    public function cards()
    {
        $data = [
            'title' => 'Cards',
            'page' => 'ui-cards'
        ];

        return view('pages/ui/cards', $data);
    }

    public function forms()
    {
        $data = [
            'title' => 'Forms',
            'page' => 'ui-forms'
        ];

        return view('pages/ui/forms', $data);
    }

    public function typography()
    {
        $data = [
            'title' => 'Typography',
            'page' => 'ui-typography'
        ];

        return view('pages/ui/typography', $data);
    }

    public function iconTabler()
    {
        $data = [
            'title' => 'Tabler Icons',
            'page' => 'icon-tabler'
        ];

        return view('pages/ui/icons_tabler', $data);
    }
}
