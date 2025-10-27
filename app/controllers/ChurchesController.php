<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\ChurchDistrict;

class ChurchesController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $districtModel = new ChurchDistrict();
        $districts = $districtModel->withChurches();
        $this->view('churches/index', compact('districts'));
    }
}
