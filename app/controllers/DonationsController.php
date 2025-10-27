<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Donation;
use App\Models\DonationReceipt;

class DonationsController extends Controller
{
    public function index(): void
    {
        $donationModel = new Donation();
        $total = $donationModel->totalAmount();
        $this->view('donations/index', ['total' => $total]);
    }
}
