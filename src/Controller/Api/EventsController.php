<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class EventsController extends ApiController
{
    public function index()
    {
        $animalId = $this->request->getQuery('animal_id');

        $events = $this->fetchTable('Events')
            ->find()
            ->where([
                'animal_id' => $animalId
            ])
            ->orderBy([
                'date_evenement' => 'DESC'
            ])
            ->all();

        return $this->jsonResponse([
            'success' => true,
            'events' => $events->toArray()
        ]);
    }

    public function add()
    {
        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse(['success' => false], 401);
        }

        $data = $this->request->getData();

        $event = $this->fetchTable('Events')->newEntity([
            'animal_id' => $data['animal_id'],
            'created_by' => $user['id'],
            'titre' => $data['titre'],
            'description' => $data['description'] ?? null,
            'date_evenement' => $data['date_evenement'],
            'type' => $data['type'] ?? 'autre',
            'statut' => $data['statut'] ?? 'a_venir',
            'created_at' => new DateTime(),
            'updated_at' => new DateTime(),
        ]);

        if (!$this->fetchTable('Events')->save($event)) {
            return $this->jsonResponse([
                'success' => false,
                'errors' => $event->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Évènement créé avec succès.',
            'event' => $event
        ], 201);
    }

    public function edit()
    {
        $id = $this->request->getQuery('id');

        $eventsTable = $this->fetchTable('Events');

        $event = $eventsTable->get($id);

        $event = $eventsTable->patchEntity(
            $event,
            $this->request->getData()
        );

        $event->updated_at = new DateTime();

        $eventsTable->save($event);

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Évènement modifié.',
            'event' => $event
        ]);
    }

    public function delete()
    {
        $id = $this->request->getQuery('id');

        $event = $this->fetchTable('Events')->get($id);

        $this->fetchTable('Events')->delete($event);

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Évènement supprimé.'
        ]);
    }
}