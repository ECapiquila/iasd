<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\User;
use App\Models\Church;
use App\Models\Group;

class SearchController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $query = trim($_GET['q'] ?? '');
        $userModel = new User();
        $churchModel = new Church();
        $groupModel = new Group();

        $users = $userModel->search($query);
        $churches = $churchModel->search($query);
        $groups = $groupModel->search($query);

        $this->view('search/index', compact('query', 'users', 'churches', 'groups'));
    }
}
