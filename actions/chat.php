<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Security;
use App\Models\Message;
use App\Models\Notification;

Auth::startSession();
if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sessão expirada.']);
    exit;
}

$security = require __DIR__ . '/../config/security.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Token inválido.']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$messageModel = new Message();
$notificationModel = new Notification();

switch ($action) {
    case 'send':
        $text = Security::sanitizeHtml($_POST['body'] ?? '');
        if ($text === '') {
            echo json_encode(['success' => false, 'message' => 'Mensagem vazia.']);
            exit;
        }
        $receiverId = (int)$_POST['receiver_id'];
        $messageId = $messageModel->create([
            'sender_id' => Auth::user()['id'],
            'receiver_id' => $receiverId,
            'body' => $text,
        ]);
        $notificationModel->create($receiverId, 'chat.new_message', ['from' => Auth::user()['id'], 'message_id' => $messageId]);
        echo json_encode(['success' => true, 'message_id' => $messageId]);
        break;
    case 'typing':
        echo json_encode(['success' => true]);
        break;
    case 'mark_read':
        echo json_encode(['success' => true]);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Ação inválida.']);
}
