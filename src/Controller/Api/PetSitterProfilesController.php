<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class PetSitterProfilesController extends ApiController
{
    public function view()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $profile = $this->fetchTable('PetSitterProfiles')->find()
            ->where(['user_id' => $user['id']])
            ->first();

        return $this->jsonResponse(['success' => true, 'profile' => $profile]);
    }

    public function saveProfile()
    {
        $user = $this->getUserFromToken();
        if (!$user) return $this->jsonResponse(['success' => false], 401);

        $table = $this->fetchTable('PetSitterProfiles');
        $data = $this->request->getData();

        $profile = $table->find()->where(['user_id' => $user['id']])->first();

        if (!$profile) {
            $profile = $table->newEmptyEntity();
            $profile->user_id = $user['id'];
            $profile->created_at = new DateTime();
        }

        $profile = $table->patchEntity($profile, [
            'description' => $data['description'] ?? null,
            'experience' => $data['experience'] ?? null,
            'service_home_boarding' => $data['service_home_boarding'] ?? 0,
            'service_promenade' => $data['service_promenade'] ?? 0,
            'service_visite' => $data['service_visite'] ?? 0,
            'disponibilites' => $data['disponibilites'] ?? null,
            'zone_geographique' => $data['zone_geographique'] ?? null,
            'animaux_acceptes' => $data['animaux_acceptes'] ?? null,
            'validation_status' => 'pending',
            'updated_at' => new DateTime(),
        ]);

        if (!$table->save($profile)) {
            return $this->jsonResponse(['success' => false, 'errors' => $profile->getErrors()], 422);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Profil pet-sitter enregistré.', 'profile' => $profile]);
    }
}