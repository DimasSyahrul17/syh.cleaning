<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Home extends BaseController
{
    public function index(): string
    {
        $serviceModel = new ServiceModel();
        $data['title'] = 'SYH Cleaning - Jasa Cuci Sepatu Profesional';
        $data['services'] = $serviceModel->findAll();
        return view('home/landing', $data);
    }
}
