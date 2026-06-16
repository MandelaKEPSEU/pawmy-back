<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AccessShare Entity
 *
 * @property int $id
 * @property int $animal_id
 * @property int $owner_id
 * @property int|null $guest_id
 * @property int|null $invitation_id
 * @property bool $perm_lecture
 * @property bool $perm_notes
 * @property bool $perm_documents
 * @property bool $perm_rappels
 * @property bool $perm_modification
 * @property string $duree_type
 * @property \Cake\I18n\DateTime|null $date_expiration
 * @property string $statut
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\Animal $animal
 * @property \App\Model\Entity\User $owner
 * @property \App\Model\Entity\User $guest
 * @property \App\Model\Entity\Invitation $invitation
 */
class AccessShare extends Entity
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
        'animal_id' => true,
        'owner_id' => true,
        'guest_id' => true,
        'invitation_id' => true,
        'perm_lecture' => true,
        'perm_notes' => true,
        'perm_documents' => true,
        'perm_rappels' => true,
        'perm_modification' => true,
        'duree_type' => true,
        'date_expiration' => true,
        'statut' => true,
        'created_at' => true,
        'updated_at' => true,
        'animal' => true,
        'owner' => true,
        'guest' => true,
        'invitation' => true,
    ];
}
