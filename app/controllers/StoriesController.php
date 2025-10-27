<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Story;

class StoriesController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $storyModel = new Story();
        $stories = $storyModel->latest();
        $this->view('stories/index', compact('stories'));
    }
}
