<?php

namespace App\Services;

use App\Core\Database;
use App\Repositories\ConversationRepository;
use App\Repositories\MessageRepository;
use RuntimeException;

class MessagingService
{
    private ConversationRepository $conversations;
    private MessageRepository $messages;

    public function __construct()
    {
        $this->conversations = new ConversationRepository();
        $this->messages = new MessageRepository();
    }

    public function startOrGetPatientConversation(int $patientId, ?int $handledBy = null): int
    {
        return $this->conversations->findOrCreatePatientConversation($patientId, $handledBy);
    }

    public function replyAsStaff(int $conversationId, int $staffUserId, string $messageBody): int
    {
        if (trim($messageBody) === '') {
            throw new RuntimeException('Message body is required.');
        }

        $conversation = $this->conversations->findDetailedById($conversationId);

        if (!$conversation) {
            throw new RuntimeException('Conversation not found.');
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $messageId = $this->messages->create([
                'conversation_id' => $conversationId,
                'sender_user_id' => $staffUserId,
                'sender_type' => 'staff',
                'message_text' => trim($messageBody),
                'is_bot_reply' => 0,
                'sent_at' => date('Y-m-d H:i:s'),
            ]);

            $this->conversations->touch($conversationId, $staffUserId, 'open');

            $db->commit();

            return $messageId;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function addBotReply(int $conversationId, string $messageBody): int
    {
        if (trim($messageBody) === '') {
            throw new RuntimeException('Bot message is required.');
        }

        $conversation = $this->conversations->findDetailedById($conversationId);

        if (!$conversation) {
            throw new RuntimeException('Conversation not found.');
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $messageId = $this->messages->create([
                'conversation_id' => $conversationId,
                'sender_user_id' => null,
                'sender_type' => 'bot',
                'message_text' => trim($messageBody),
                'is_bot_reply' => 1,
                'sent_at' => date('Y-m-d H:i:s'),
            ]);

            $this->conversations->touch($conversationId, null, 'bot_only');

            $db->commit();

            return $messageId;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function getConversationThread(int $conversationId): array
    {
        $conversation = $this->conversations->findDetailedById($conversationId);

        if (!$conversation) {
            throw new RuntimeException('Conversation not found.');
        }

        return [
            'conversation' => $conversation,
            'messages' => $this->messages->getByConversationId($conversationId),
        ];
    }

    public function getStaffInbox(int $page = 1, int $perPage = 15): array
    {
        $offset = ($page - 1) * $perPage;

        return [
            'items' => $this->conversations->paginateForStaff($perPage, $offset),
            'total' => $this->conversations->countForStaff(),
            'page' => $page,
            'perPage' => $perPage,
        ];
    }
}