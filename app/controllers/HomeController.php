<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Post;
use App\Models\Ad;

class HomeController extends Controller
{
    public function index(): void
    {
        $postModel = new Post();
        $adModel = new Ad();
        $posts = $postModel->latestPublic(5);
        $ads = $adModel->activeAds();
        $this->view('feed/home', [
            'posts' => $posts,
            'ads' => $ads,
        ]);
    }
}
