<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class CareRequestsController extends ApiController
{
    public function index()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $careRequests = $this->fetchTable('CareRequests')->find()
            ->where([
                'OR' => [
                    ['owner_id' => $user['id']],
                    ['recipient_id' => $user['id']]
                ]
            ])
            ->orderBy(['created_at' => 'DESC'])
            ->all();

        return $this->jsonResponse(['success' => true, 'care_requests' => $careRequests->toArray()]);
    }

    public function add()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $data = $this->request->getData();

        $careRequest = $this->fetchTable('CareRequests')->newEntity([
            'animal_id' => $data['animal_id'],
            'owner_id' => $user['id'],
            'recipient_id' => $data['recipient_id'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
            'lieu_garde' => $data['lieu_garde'] ?? 'domicile_proprietaire',
            'consignes' => $data['consignes'] ?? null,
            'statut' => 'en_attente',
            'created_at' => new DateTime(),
            'updated_at' => new DateTime(),
        ]);

        if (!$this->fetchTable('CareRequests')->save($careRequest)) {
            return $this->jsonResponse(['success' => false, 'errors' => $careRequest->getErrors()], 422);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Demande de garde créée.', 'care_request' => $careRequest], 201);
    }

    public function respond()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $id = $this->request->getQuery('id');
        $data = $this->request->getData();

        $careRequest = $this->fetchTable('CareRequests')->find()
            ->where(['id' => $id, 'recipient_id' => $user['id']])
            ->first();

        if (!$careRequest) return $this->jsonResponse(['success' => false, 'message' => 'Demande introuvable.'], 404);

        $careRequest->statut = $data['statut'] ?? 'refusee';
        $careRequest->updated_at = new DateTime();

        $this->fetchTable('CareRequests')->save($careRequest);

        return $this->jsonResponse(['success' => true, 'message' => 'Réponse enregistrée.', 'care_request' => $careRequest]);
    }
}