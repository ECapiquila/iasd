<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Profile;
use App\Models\Post;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Friendship;

class ProfileController extends Controller
{
    public function show(int $id): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $profileModel = new Profile();
        $postModel = new Post();
        $walletModel = new Wallet();
        $friendshipModel = new Friendship();

        $profileUser = $profileModel->findFullByUser($id);
        if (!$profileUser) {
            Response::redirect('/feed');
        }

        $posts = $postModel->byUser($id);
        $wallet = $walletModel->forUser($id);
        $isFriend = $friendshipModel->isFriend(Auth::user()['id'], $id);
        $birthdayToday = $profileUser['birthday'] ? is_birthday_today($profileUser['birthday']) : false;

        $this->view('profile/show', compact('profileUser', 'posts', 'wallet', 'isFriend', 'birthdayToday'));
    }

    public function gift(int $id): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $walletModel = new Wallet();
        $transactionModel = new WalletTransaction();
        $amount = (float)($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            $_SESSION['flash']['danger'][] = 'Valor inválido para presentear.';
            Response::back();
        }

        try {
            $walletModel->transfer(Auth::user()['id'], $id, $amount, 'gift');
            $transactionModel->logGift(Auth::user()['id'], $id, $amount);
            $_SESSION['flash']['success'][] = 'Presente enviado com sucesso!';
        } catch (\RuntimeException $e) {
            $_SESSION['flash']['danger'][] = $e->getMessage();
        }
        Response::back();
    }
}
