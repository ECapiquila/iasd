<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Security;
use Core\Response;
use App\Models\Donation;
use App\Models\DonationReceipt;
use App\Models\AuditLog;

Auth::startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::redirect('/donations');
}

$security = require __DIR__ . '/../config/security.php';
if (!Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
    $_SESSION['flash']['danger'][] = 'Token CSRF inválido.';
    Response::back();
}

$donationModel = new Donation();
$receiptModel = new DonationReceipt();
$audit = new AuditLog();

$donationId = $donationModel->create([
    'user_id' => Auth::user()['id'] ?? null,
    'amount' => (float)$_POST['amount'],
    'message' => $_POST['message'] ?? null,
]);

if (!empty($_FILES['receipt']['name'])) {
    $upload = upload_file($_FILES['receipt'], __DIR__ . '/../public/uploads/receipts', 'document');
    if ($upload['success']) {
        $receiptModel->attach($donationId, $upload['path']);
    } else {
        $_SESSION['flash']['warning'][] = $upload['message'];
    }
}

$audit->log(Auth::user()['id'] ?? 0, 'donation', 'donation', $donationId, ['amount' => $_POST['amount']]);
$_SESSION['flash']['success'][] = 'Obrigado pela sua contribuição!';
Response::redirect('/donations');
