<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Firestore;
use Kreait\Firebase\Auth;
use Google\Cloud\Firestore\FieldValue;

class FirebaseChatService
{
    private $firestore;
    private $auth;
    private $database;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials.file'))
            ->withProjectId(config('firebase.project_id'));

        $this->firestore = $factory->createFirestore();
        $this->auth = $factory->createAuth();
        $this->database = $this->firestore->database();
    }

    /**
     * Create a new chat room in Firestore
     */
    public function createChatRoom(string $chatId, array $participantIds, string $chatName = null): string
    {
        $chatRef = $this->database->collection('chats')->document($chatId);

        $chatData = [
            'id' => $chatId,
            'name' => $chatName,
            'type' => 'private',
            'participants' => $participantIds,
            'created_at' => FieldValue::serverTimestamp(),
            'updated_at' => FieldValue::serverTimestamp(),
            'last_message' => null,
            'last_message_sender' => null,
            'last_message_time' => null,
            'unread_count' => [],
        ];

        foreach ($participantIds as $participantId) {
            if (!empty($participantId)) {
                $chatData['unread_count'][$participantId] = 0;
            }
        }

        $chatRef->set($chatData);
        return $chatId;
    }

    /**
     * Send a message to Firestore
     */
    public function sendMessage(string $chatId, array $messageData): string
    {
        $messageId = uniqid('msg_', true);

        $messageRef = $this->database->collection('chats')
            ->document($chatId)
            ->collection('messages')
            ->document($messageId);

        $message = [
            'id' => $messageId,
            'chat_id' => $chatId,
            'sender_id' => $messageData['sender_id'],
            'sender_name' => $messageData['sender_name'],
            'message' => $messageData['message'],
            'type' => $messageData['type'] ?? 'text',
            'file_url' => $messageData['file_url'] ?? null,
            'file_name' => $messageData['file_name'] ?? null,
            'file_size' => $messageData['file_size'] ?? null,
            'timestamp' => FieldValue::serverTimestamp(),
            'read_by' => [$messageData['sender_id']],
            'is_read' => false,
        ];

        $messageRef->set($message);

        // Update chat last message
        $chatRef = $this->database->collection('chats')->document($chatId);
        $chatRef->update([
            ['path' => 'last_message', 'value' => $messageData['message']],
            ['path' => 'last_message_sender', 'value' => $messageData['sender_name']],
            ['path' => 'last_message_time', 'value' => FieldValue::serverTimestamp()],
            ['path' => 'updated_at', 'value' => FieldValue::serverTimestamp()],
        ]);

        // Increment unread count
        $chatSnapshot = $chatRef->snapshot();
        if ($chatSnapshot->exists()) {
            $participants = $chatSnapshot->data()['participants'] ?? [];
            $unreadCount = $chatSnapshot->data()['unread_count'] ?? [];

            foreach ($participants as $participantId) {
                if ($participantId != $messageData['sender_id'] && !empty($participantId)) {
                    $currentCount = $unreadCount[$participantId] ?? 0;
                    $chatRef->update([
                        ['path' => 'unread_count.' . $participantId, 'value' => $currentCount + 1]
                    ]);
                }
            }
        }

        return $messageId;
    }

    /**
     * Get real-time message updates
     */
    public function listenToMessages(string $chatId, callable $callback): void
    {
        $query = $this->database->collection('chats')
            ->document($chatId)
            ->collection('messages')
            ->orderBy('timestamp', 'desc')
            ->limit(50);

        $query->onSnapshot(function ($snapshot) use ($callback) {
            $messages = [];
            foreach ($snapshot->documents() as $document) {
                $messages[] = $document->data();
            }
            $callback(array_reverse($messages));
        });
    }

    /**
     * Mark messages as read
     */
    public function markMessagesAsRead(string $chatId, string $userId): void
    {
        $chatRef = $this->database->collection('chats')->document($chatId);
        $chatRef->update([
            ['path' => 'unread_count.' . $userId, 'value' => 0]
        ]);

        $messagesQuery = $this->database->collection('chats')
            ->document($chatId)
            ->collection('messages')
            ->where('read_by', 'not-array-contains', $userId);

        $messagesSnapshot = $messagesQuery->documents();

        foreach ($messagesSnapshot as $document) {
            $document->reference()->update([
                ['path' => 'read_by', 'value' => FieldValue::arrayUnion([$userId])]
            ]);
        }
    }

    /**
     * Create Firebase user
     */
    public function createFirebaseUser(array $userData): string
    {
        $userProperties = [
            'email' => $userData['email'],
            'password' => $userData['password'],
            'displayName' => $userData['name'] ?? $userData['email'],
            'disabled' => false,
        ];

        $userRecord = $this->auth->createUser($userProperties);
        return $userRecord->uid;
    }

    /**
     * Update Firebase user
     */
    public function updateFirebaseUser(string $uid, array $userData): void
    {
        $properties = [];
        if (isset($userData['email'])) $properties['email'] = $userData['email'];
        if (isset($userData['name'])) $properties['displayName'] = $userData['name'];

        if (!empty($properties)) {
            $this->auth->updateUser($uid, $properties);
        }
    }

    /**
     * Get Firebase user by email
     */
    public function getFirebaseUserByEmail(string $email)
    {
        try {
            return $this->auth->getUserByEmail($email);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Delete Firebase user
     */
    public function deleteFirebaseUser(string $uid): void
    {
        $this->auth->deleteUser($uid);
    }
}
