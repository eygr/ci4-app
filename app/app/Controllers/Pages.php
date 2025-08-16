<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home | Web Programming'
        ];
        return view("pages/home", $data);
    }

    public function about()
    {
        $data = [
            'title' => 'About | Web Programming'
        ];
        return view("pages/about", $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'Contact Us',
            'alamat' => [
            [
                'tipe' => 'Rumah',
                'alamat' => 'Jalan abc',
                'kota' => 'Bandung'
            ], 
            [   
                'tipe' => 'Kantor',
                'alamat' => 'Setiabudi',
                'kota' => 'Jakarta' 
            ]
        ]

        ];
        return view("pages/contact", $data);    
    }
}
