<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class ReviewsController extends ApiController
{
    public function add()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $data = $this->request->getData();

        $review = $this->fetchTable('Reviews')->newEntity([
            'care_request_id' => $data['care_request_id'],
            'author_id' => $user['id'],
            'note' => $data['note'],
            'commentaire' => $data['commentaire'] ?? null,
            'created_at' => new DateTime(),
        ]);

        if (!$this->fetchTable('Reviews')->save($review)) {
            return $this->jsonResponse(['success' => false, 'errors' => $review->getErrors()], 422);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Avis ajouté.', 'review' => $review], 201);
    }
}