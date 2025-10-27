<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Group;

class GroupsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $groupModel = new Group();
        $groups = $groupModel->all();
        $this->view('groups/index', compact('groups'));
    }
}
