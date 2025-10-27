<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Reel;

class ReelsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $reelModel = new Reel();
        $reels = $reelModel->latest();
        $stats = $reelModel->ctrComparison();
        $this->view('reels/index', compact('reels', 'stats'));
    }
}
