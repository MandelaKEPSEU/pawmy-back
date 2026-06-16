<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class AnimalsController extends ApiController
{
    public function index()
    {
        $this->request->allowMethod(['get']);

        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Token absent ou invalide.'
            ], 401);
        }

        $animals = $this->fetchTable('Animals')
            ->find()
            ->where([
                'owner_id' => $user['id'],
                'deleted_at IS' => null
            ])
            ->all();

        return $this->jsonResponse([
            'success' => true,
            'animals' => $animals->toArray()
        ]);
    }

    public function view()
    {
        $this->request->allowMethod(['get']);

        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Token absent ou invalide.'
            ], 401);
        }

        $id = $this->request->getQuery('id');

        if (!$id) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'ID animal manquant.'
            ], 400);
        }

        $animal = $this->fetchTable('Animals')
            ->find()
            ->where([
                'id' => $id,
                'owner_id' => $user['id'],
                'deleted_at IS' => null
            ])
            ->first();

        if (!$animal) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Animal introuvable.'
            ], 404);
        }

        return $this->jsonResponse([
            'success' => true,
            'animal' => $animal
        ]);
    }

    public function add()
    {
        $this->request->allowMethod(['post']);

        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false
            ], 401);
        }

        $data = $this->request->getData();

        $animal = $this->fetchTable('Animals')->newEntity([
            'owner_id' => $user['id'],
            'species_id' => $data['species_id'],
            'breed_id' => $data['breed_id'] ?? null,
            'nom' => $data['nom'],
            'date_naissance' => $data['date_naissance'] ?? null,
            'sexe' => $data['sexe'] ?? null,
            'poids' => $data['poids'] ?? null,
            'description' => $data['description'] ?? null,
            'created_at' => new DateTime(),
            'updated_at' => new DateTime()
        ]);

        if (!$this->fetchTable('Animals')->save($animal)) {
            return $this->jsonResponse([
                'success' => false,
                'errors' => $animal->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Animal créé avec succès.',
            'animal' => $animal
        ], 201);
    }

    public function edit()
    {
        $this->request->allowMethod(['put']);

        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false
            ], 401);
        }

        $id = $this->request->getQuery('id');

        $animalsTable = $this->fetchTable('Animals');

        $animal = $animalsTable->find()
            ->where([
                'id' => $id,
                'owner_id' => $user['id'],
                'deleted_at IS' => null
            ])
            ->first();

        if (!$animal) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Animal introuvable.'
            ], 404);
        }

        $animal = $animalsTable->patchEntity(
            $animal,
            $this->request->getData()
        );

        $animal->updated_at = new DateTime();

        if (!$animalsTable->save($animal)) {
            return $this->jsonResponse([
                'success' => false,
                'errors' => $animal->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Animal modifié.',
            'animal' => $animal
        ]);
    }

    public function delete()
    {
        $this->request->allowMethod(['delete']);

        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false
            ], 401);
        }

        $id = $this->request->getQuery('id');

        $animalsTable = $this->fetchTable('Animals');

        $animal = $animalsTable->find()
            ->where([
                'id' => $id,
                'owner_id' => $user['id']
            ])
            ->first();

        if (!$animal) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Animal introuvable.'
            ], 404);
        }

        $animal->deleted_at = new DateTime();

        $animalsTable->save($animal);

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Animal supprimé.'
        ]);
    }
}