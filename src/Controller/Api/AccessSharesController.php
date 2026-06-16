<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class AccessSharesController extends ApiController
{
    public function index()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $animalId = $this->request->getQuery('animal_id');
        if (!$animalId) return $this->jsonResponse(['success' => false, 'message' => 'animal_id requis.'], 400);

        $sharesTable = $this->fetchTable('AccessShares');
        $shares = $sharesTable->find()
            ->where(['animal_id' => $animalId, 'owner_id' => $user['id']])
            ->all();

        $result = [];
        foreach ($shares->toArray() as $share) {
            $shareArray = $share->toArray();

            if ($share->guest_id) {
                $guest = $this->fetchTable('Users')->find()
                    ->select(['id', 'nom', 'prenom', 'email'])
                    ->where(['id' => $share->guest_id])
                    ->first();

                $shareArray['guest_nom']    = $guest ? $guest->nom : null;
                $shareArray['guest_prenom'] = $guest ? $guest->prenom : null;
                $shareArray['guest_email']  = $guest ? $guest->email : null;
            }

            $result[] = $shareArray;
        }

        return $this->jsonResponse(['success' => true, 'shares' => $result]);
    }

    public function add()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $data = $this->request->getData();

        if (empty($data['animal_id']) || empty($data['guest_email'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'animal_id et guest_email requis.'], 400);
        }

        $usersTable = $this->fetchTable('Users');
        $guest = $usersTable->find()->where(['email' => $data['guest_email']])->first();

        if (!$guest) {
            return $this->jsonResponse(['success' => false, 'message' => 'Aucun compte trouve avec cet email.'], 404);
        }

        if ($guest->id === $user['id']) {
            return $this->jsonResponse(['success' => false, 'message' => 'Vous ne pouvez pas partager avec vous-meme.'], 400);
        }

        $sharesTable = $this->fetchTable('AccessShares');

        $existing = $sharesTable->find()->where([
            'animal_id' => $data['animal_id'],
            'owner_id'  => $user['id'],
            'guest_id'  => $guest->id,
        ])->first();

        if ($existing) {
            return $this->jsonResponse(['success' => false, 'message' => 'Acces deja partage avec cet utilisateur.'], 409);
        }

        $share = $sharesTable->newEntity([
            'animal_id'         => $data['animal_id'],
            'owner_id'          => $user['id'],
            'guest_id'          => $guest->id,
            'perm_lecture'      => $data['perm_lecture'] ?? 1,
            'perm_notes'        => $data['perm_notes'] ?? 0,
            'perm_documents'    => $data['perm_documents'] ?? 0,
            'perm_rappels'      => $data['perm_rappels'] ?? 0,
            'perm_modification' => $data['perm_modification'] ?? 0,
            'duree_type'        => $data['duree_type'] ?? 'permanent',
            'date_expiration'   => $data['date_expiration'] ?? null,
            'statut'            => 'actif',
            'created_at'        => new DateTime(),
            'updated_at'        => new DateTime(),
        ]);

        if (!$sharesTable->save($share)) {
            return $this->jsonResponse(['success' => false, 'errors' => $share->getErrors()], 422);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Acces partage.', 'share' => $share], 201);
    }

    public function revoke()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $id = $this->request->getQuery('id');
        $sharesTable = $this->fetchTable('AccessShares');

        $share = $sharesTable->find()->where(['id' => $id, 'owner_id' => $user['id']])->first();

        if (!$share) return $this->jsonResponse(['success' => false, 'message' => 'Acces introuvable.'], 404);

        $share->statut = 'revoque';
        $share->updated_at = new DateTime();
        $sharesTable->save($share);

        return $this->jsonResponse(['success' => true, 'message' => 'Acces revoque.']);
    }
}