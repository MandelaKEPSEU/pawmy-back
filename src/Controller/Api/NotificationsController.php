<?php
declare(strict_types=1);

namespace App\Controller\Api;

class NotificationsController extends ApiController
{
    public function index()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $notifications = $this->fetchTable('Notifications')->find()
            ->where(['user_id' => $user['id']])
            ->orderBy(['created_at' => 'DESC'])
            ->all();

        return $this->jsonResponse(['success' => true, 'notifications' => $notifications->toArray()]);
    }

    public function markAsRead()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $id = $this->request->getQuery('id');

        $notification = $this->fetchTable('Notifications')->find()
            ->where(['id' => $id, 'user_id' => $user['id']])
            ->first();

        if (!$notification) return $this->jsonResponse(['success' => false, 'message' => 'Notification introuvable.'], 404);

        $notification->lu = 1;
        $this->fetchTable('Notifications')->save($notification);

        return $this->jsonResponse(['success' => true, 'message' => 'Notification lue.']);
    }
}