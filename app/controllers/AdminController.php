<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Donation;
use App\Models\Wallet;
use App\Models\PayoutRequest;
use App\Models\Reel;
use App\Models\User;
use App\Models\AuditLog;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        Auth::ensureRole(['admin']);
        $donationModel = new Donation();
        $walletModel = new Wallet();
        $payoutModel = new PayoutRequest();
        $reelModel = new Reel();
        $userModel = new User();

        $widgets = [
            'total_donations' => $donationModel->totalAmount(),
            'circulating_balance' => $walletModel->totalBalance(),
            'pending_payouts' => $payoutModel->pendingCount(),
            'reels_ctr' => $reelModel->ctrComparison(),
            'user_growth' => $userModel->growthStats(),
        ];

        $this->view('admin/dashboard', compact('widgets'));
    }

    public function audit(): void
    {
        Auth::ensureRole(['admin', 'moderador']);
        $auditModel = new AuditLog();
        $logs = $auditModel->latest();
        $this->view('admin/audit', compact('logs'));
    }
}
