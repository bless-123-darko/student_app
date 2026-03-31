<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Chat;
use App\Models\User;
use App\Helpers\Helper;

class ChatController extends Controller
{
    private Chat $chatModel;
    private User $userModel;

    public function __construct()
    {
        $this->chatModel = new Chat();
        $this->userModel = new User();
    }

    public function inbox(): void
    {
        $this->requireAuth();
        $user    = $this->auth();
        $threads = $this->chatModel->getInboxThreads($user['id']);

        $this->view('chat.inbox', [
            'title'   => 'Messages',
            'threads' => $threads,
        ]);
    }

    public function conversation(array $params): void
    {
        $this->requireAuth();
        $user      = $this->auth();
        $otherId   = (int) $params['user_id'];
        $otherUser = $this->userModel->find($otherId);

        if (!$otherUser) {
            $this->setFlash('error', 'User not found.');
            $this->redirect(Helper::baseUrl('chat'));
        }

        $messages = $this->chatModel->getConversation($user['id'], $otherId);
        $this->chatModel->markRead($otherId, $user['id']);

        $this->view('chat.conversation', [
            'title'     => "Chat with {$otherUser['name']}",
            'otherUser' => $otherUser,
            'messages'  => $messages,
            'csrf'      => Helper::generateCsrfToken(),
        ]);
    }

    public function send(): void
    {
        $this->requireAuth();
        $user       = $this->auth();
        $receiverId = (int) $this->post('receiver_id', 0);
        $message    = trim(Helper::sanitize($this->post('message', '')));

        if (!$receiverId || $message === '') {
            $this->json(['error' => 'Receiver and message are required.'], 422);
            return;
        }

        if (strlen($message) > 2000) {
            $this->json(['error' => 'Message is too long.'], 422);
            return;
        }

        if ($receiverId === (int) $user['id']) {
            $this->json(['error' => 'You cannot send a message to yourself.'], 422);
            return;
        }

        $receiver = $this->userModel->find($receiverId);
        if (!$receiver) {
            $this->json(['error' => 'Recipient not found.'], 404);
            return;
        }

        $id = $this->chatModel->create([
            'sender_id'   => $user['id'],
            'receiver_id' => $receiverId,
            'message'     => $message,
            'order_id'    => $this->post('order_id') ?: null,
        ]);

        $chat = $this->chatModel->queryOne(
            "SELECT c.*, u.name AS sender_name, u.avatar AS sender_avatar FROM chats c JOIN users u ON c.sender_id = u.id WHERE c.id = ?",
            [$id]
        );

        $this->json(['success' => true, 'message' => $chat]);
        return;
    }

    public function poll(array $params): void
    {
        $this->requireAuth();
        $user    = $this->auth();
        $otherId = (int) $params['user_id'];
        $afterId = (int) $this->get('after', 0);

        $messages = $this->chatModel->getNewMessages($user['id'], $otherId, $afterId);
        $this->chatModel->markRead($otherId, $user['id']);

        $this->json(['messages' => $messages]);
        return;
    }
}
