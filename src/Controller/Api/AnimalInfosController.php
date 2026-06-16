<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class AnimalInfosController extends ApiController
{
    public function index()
    {
        $this->request->allowMethod(['get']);

        $user = $this->getUserFromToken();
        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Token absent ou invalide.'], 401);
        }

        $animalId = $this->request->getQuery('animal_id');
        if (!$animalId) {
            return $this->jsonResponse(['success' => false, 'message' => 'animal_id est requis.'], 400);
        }

        $animalsTable = $this->fetchTable('Animals');
        $animal = $animalsTable->find()
            ->where(['id' => $animalId, 'owner_id' => $user['id'], 'deleted_at IS' => null])
            ->first();

        if (!$animal) {
            return $this->jsonResponse(['success' => false, 'message' => 'Animal introuvable.'], 404);
        }

        $infosTable = $this->fetchTable('AnimalInfos');
        $infos = $infosTable->find()
            ->where(['animal_id' => $animalId])
            ->orderBy(['created_at' => 'DESC'])
            ->all();

        return $this->jsonResponse([
            'success' => true,
            'animal_infos' => $infos->toArray()
        ]);
    }

    public function add()
    {
        $this->request->allowMethod(['post']);

        $user = $this->getUserFromToken();
        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Token absent ou invalide.'], 401);
        }

        $data = $this->request->getData();

        if (empty($data['animal_id']) || empty($data['type']) || empty($data['titre'])) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'animal_id, type et titre sont requis.'
            ], 400);
        }

        $animalsTable = $this->fetchTable('Animals');
        $animal = $animalsTable->find()
            ->where(['id' => $data['animal_id'], 'owner_id' => $user['id'], 'deleted_at IS' => null])
            ->first();

        if (!$animal) {
            return $this->jsonResponse(['success' => false, 'message' => 'Animal introuvable.'], 404);
        }

        $infosTable = $this->fetchTable('AnimalInfos');

        $info = $infosTable->newEntity([
            'animal_id' => $data['animal_id'],
            'type' => $data['type'],
            'titre' => $data['titre'],
            'description' => $data['description'] ?? null,
            'date_info' => $data['date_info'] ?? null,
            'created_at' => new DateTime(),
            'updated_at' => new DateTime(),
        ]);

        if (!$infosTable->save($info)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Erreur lors de la création.',
                'errors' => $info->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Information ajoutée avec succès.',
            'animal_info' => $info
        ], 201);
    }

    public function edit()
    {
        $this->request->allowMethod(['put']);

        $user = $this->getUserFromToken();
        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Token absent ou invalide.'], 401);
        }

        $id = $this->request->getQuery('id');
        if (!$id) {
            return $this->jsonResponse(['success' => false, 'message' => 'id est requis.'], 400);
        }

        $infosTable = $this->fetchTable('AnimalInfos');

        $info = $infosTable->find()
            ->contain(['Animals'])
            ->where(['AnimalInfos.id' => $id, 'Animals.owner_id' => $user['id']])
            ->first();

        if (!$info) {
            return $this->jsonResponse(['success' => false, 'message' => 'Information introuvable.'], 404);
        }

        $data = $this->request->getData();

        $info = $infosTable->patchEntity($info, [
            'type' => $data['type'] ?? $info->type,
            'titre' => $data['titre'] ?? $info->titre,
            'description' => $data['description'] ?? $info->description,
            'date_info' => $data['date_info'] ?? $info->date_info,
            'updated_at' => new DateTime(),
        ]);

        if (!$infosTable->save($info)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Erreur lors de la modification.',
                'errors' => $info->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Information modifiée avec succès.',
            'animal_info' => $info
        ]);
    }

    public function delete()
    {
        $this->request->allowMethod(['delete']);

        $user = $this->getUserFromToken();
        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Token absent ou invalide.'], 401);
        }

        $id = $this->request->getQuery('id');
        if (!$id) {
            return $this->jsonResponse(['success' => false, 'message' => 'id est requis.'], 400);
        }

        $infosTable = $this->fetchTable('AnimalInfos');

        $info = $infosTable->find()
            ->contain(['Animals'])
            ->where(['AnimalInfos.id' => $id, 'Animals.owner_id' => $user['id']])
            ->first();

        if (!$info) {
            return $this->jsonResponse(['success' => false, 'message' => 'Information introuvable.'], 404);
        }

        if (!$infosTable->delete($info)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Erreur lors de la suppression.'], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Information supprimée avec succès.'
        ]);
    }
}