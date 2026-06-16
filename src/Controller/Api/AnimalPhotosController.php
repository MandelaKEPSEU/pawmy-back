<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class AnimalPhotosController extends ApiController
{
    public function index()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $animalId = $this->request->getQuery('animal_id');

        $photos = $this->fetchTable('AnimalPhotos')->find()
            ->contain(['Animals'])
            ->where(['AnimalPhotos.animal_id' => $animalId, 'Animals.owner_id' => $user['id']])
            ->all();

        return $this->jsonResponse(['success' => true, 'photos' => $photos->toArray()]);
    }

    public function add()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $data = $this->request->getData();

        $photo = $this->fetchTable('AnimalPhotos')->newEntity([
            'animal_id' => $data['animal_id'],
            'uploaded_by' => $user['id'],
            'url' => $data['url'],
            'type_mime' => $data['type_mime'] ?? 'image/jpeg',
            'taille_octets' => $data['taille_octets'] ?? 0,
            'is_profile' => $data['is_profile'] ?? 0,
            'created_at' => new DateTime(),
        ]);

        if (!$this->fetchTable('AnimalPhotos')->save($photo)) {
            return $this->jsonResponse(['success' => false, 'errors' => $photo->getErrors()], 422);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Photo ajoutée.', 'photo' => $photo], 201);
    }

    public function delete()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $id = $this->request->getQuery('id');

        $photo = $this->fetchTable('AnimalPhotos')->find()
            ->contain(['Animals'])
            ->where(['AnimalPhotos.id' => $id, 'Animals.owner_id' => $user['id']])
            ->first();

        if (!$photo) return $this->jsonResponse(['success' => false, 'message' => 'Photo introuvable.'], 404);

        $this->fetchTable('AnimalPhotos')->delete($photo);

        return $this->jsonResponse(['success' => true, 'message' => 'Photo supprimée.']);
    }
}