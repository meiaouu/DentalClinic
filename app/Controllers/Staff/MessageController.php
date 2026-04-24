<?php

namespace App\Controllers\Staff;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Services\MessagingService;

class MessageController
{
    private MessagingService $messaging;

    public function __construct()
    {
        $this->messaging = new MessagingService();
    }

    public function index(): void
    {
        Auth::requireRole('staff');

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $data = $this->messaging->getStaffInbox($page, 15);

        View::render('staff.messages.index', [
            'conversations' => $data['items'],
            'total' => $data['total'],
            'page' => $data['page'],
            'perPage' => $data['perPage'],
            'flash_success' => Session::get('flash_success'),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function show(): void
    {
        Auth::requireRole('staff');

        $conversationId = (int) ($_GET['id'] ?? 0);

        try {
            $thread = $this->messaging->getConversationThread($conversationId);

            View::render('staff.messages.show', [
                'conversation' => $thread['conversation'],
                'messages' => $thread['messages'],
                'flash_success' => Session::get('flash_success'),
                'flash_error' => Session::get('flash_error'),
            ]);
        } catch (\Throwable $e) {
            http_response_code(404);
            exit(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function reply(): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staffUser = Auth::user();
        $conversationId = (int) ($_POST['conversation_id'] ?? 0);

        try {
            $this->messaging->replyAsStaff(
                $conversationId,
                (int) $staffUser['user_id'],
                trim($_POST['message_body'] ?? '')
            );

            Session::set('flash_success', 'Reply sent successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        header('Location: /staff/messages/show?id=' . urlencode((string) $conversationId));
        exit;
    }
}