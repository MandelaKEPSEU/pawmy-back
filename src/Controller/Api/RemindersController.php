<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class RemindersController extends ApiController
{
    public function index()
    {
        $animalId = $this->request->getQuery('animal_id');

        $reminders = $this->fetchTable('Reminders')
            ->find()
            ->where([
                'animal_id' => $animalId
            ])
            ->orderBy([
                'date_rappel' => 'ASC'
            ])
            ->all();

        return $this->jsonResponse([
            'success' => true,
            'reminders' => $reminders->toArray()
        ]);
    }

    public function add()
    {
        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false
            ], 401);
        }

        $data = $this->request->getData();

        $reminder = $this->fetchTable('Reminders')->newEntity([
            'animal_id' => $data['animal_id'],
            'user_id' => $user['id'],
            'event_id' => $data['event_id'] ?? null,
            'titre' => $data['titre'],
            'description' => $data['description'] ?? null,
            'date_rappel' => $data['date_rappel'],
            'type' => $data['type'] ?? 'autre',
            'statut' => $data['statut'] ?? 'pending',
            'recurrence' => $data['recurrence'] ?? 'aucune',
            'created_at' => new DateTime(),
            'updated_at' => new DateTime(),
        ]);

        if (!$this->fetchTable('Reminders')->save($reminder)) {
            return $this->jsonResponse([
                'success' => false,
                'errors' => $reminder->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Rappel créé avec succès.',
            'reminder' => $reminder
        ], 201);
    }

    public function edit()
    {
        $id = $this->request->getQuery('id');

        $remindersTable = $this->fetchTable('Reminders');

        $reminder = $remindersTable->get($id);

        $reminder = $remindersTable->patchEntity(
            $reminder,
            $this->request->getData()
        );

        $reminder->updated_at = new DateTime();

        $remindersTable->save($reminder);

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Rappel modifié.',
            'reminder' => $reminder
        ]);
    }

    public function delete()
    {
        $id = $this->request->getQuery('id');

        $reminder = $this->fetchTable('Reminders')->get($id);

        $this->fetchTable('Reminders')->delete($reminder);

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Rappel supprimé.'
        ]);
    }
}