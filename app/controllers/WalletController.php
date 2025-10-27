<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\PayoutRequest;

class WalletController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }
        $walletModel = new Wallet();
        $transactionModel = new WalletTransaction();
        $payoutModel = new PayoutRequest();

        $wallet = $walletModel->forUser(Auth::user()['id']);
        $transactions = $transactionModel->forWallet($wallet['id']);
        $payouts = $payoutModel->forUser(Auth::user()['id']);

        $this->view('wallet/index', compact('wallet', 'transactions', 'payouts'));
    }
}
