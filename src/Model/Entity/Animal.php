<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Animal Entity
 *
 * @property int $id
 * @property int $owner_id
 * @property int $species_id
 * @property int|null $breed_id
 * @property string $nom
 * @property \Cake\I18n\Date|null $date_naissance
 * @property string $sexe
 * @property string|null $poids
 * @property string|null $description
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\User $owner
 * @property \App\Model\Entity\Species $species
 * @property \App\Model\Entity\Breed $breed
 * @property \App\Model\Entity\AccessShare[] $access_shares
 * @property \App\Model\Entity\AnimalInfo[] $animal_infos
 * @property \App\Model\Entity\AnimalPhoto[] $animal_photos
 * @property \App\Model\Entity\CareRequest[] $care_requests
 * @property \App\Model\Entity\Document[] $documents
 * @property \App\Model\Entity\Event[] $events
 * @property \App\Model\Entity\PendingInvitation[] $pending_invitations
 * @property \App\Model\Entity\Reminder[] $reminders
 */
class Animal extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'owner_id' => true,
        'species_id' => true,
        'breed_id' => true,
        'nom' => true,
        'date_naissance' => true,
        'sexe' => true,
        'poids' => true,
        'description' => true,
        'created_at' => true,
        'updated_at' => true,
        'deleted_at' => true,
        'owner' => true,
        'species' => true,
        'breed' => true,
        'access_shares' => true,
        'animal_infos' => true,
        'animal_photos' => true,
        'care_requests' => true,
        'documents' => true,
        'events' => true,
        'pending_invitations' => true,
        'reminders' => true,
    ];
}
