<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class DocumentsController extends ApiController
{
    public function index()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false, 'message' => 'Token invalide.'], 401);

        $animalId = $this->request->getQuery('animal_id');

        $documents = $this->fetchTable('Documents')->find()
            ->contain(['Animals'])
            ->where(['Documents.animal_id' => $animalId, 'Animals.owner_id' => $user['id']])
            ->all();

        return $this->jsonResponse(['success' => true, 'documents' => $documents->toArray()]);
    }

    public function add()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false, 'message' => 'Token invalide.'], 401);

        $data = $this->request->getData();

        $document = $this->fetchTable('Documents')->newEntity([
            'animal_id' => $data['animal_id'],
            'uploaded_by' => $user['id'],
            'titre' => $data['titre'],
            'type' => $data['type'] ?? 'autre',
            'url' => $data['url'],
            'type_mime' => $data['type_mime'] ?? 'application/pdf',
            'taille_octets' => $data['taille_octets'] ?? 0,
            'created_at' => new DateTime(),
        ]);

        if (!$this->fetchTable('Documents')->save($document)) {
            return $this->jsonResponse(['success' => false, 'errors' => $document->getErrors()], 422);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Document ajouté.', 'document' => $document], 201);
    }

    public function delete()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false, 'message' => 'Token invalide.'], 401);

        $id = $this->request->getQuery('id');

        $doc = $this->fetchTable('Documents')->find()
            ->contain(['Animals'])
            ->where(['Documents.id' => $id, 'Animals.owner_id' => $user['id']])
            ->first();

        if (!$doc) return $this->jsonResponse(['success' => false, 'message' => 'Document introuvable.'], 404);

        $this->fetchTable('Documents')->delete($doc);

        return $this->jsonResponse(['success' => true, 'message' => 'Document supprimé.']);
    }
}