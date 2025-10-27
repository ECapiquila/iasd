<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\RecommendationLetter;
use App\Models\Church;

class LettersController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $letterModel = new RecommendationLetter();
        $churchModel = new Church();
        $letters = $letterModel->forUser(Auth::user()['id']);
        $churches = $churchModel->all();

        $this->view('letters/index', compact('letters', 'churches'));
    }
}
