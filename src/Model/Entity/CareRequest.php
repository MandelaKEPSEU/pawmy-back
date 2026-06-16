<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CareRequest Entity
 *
 * @property int $id
 * @property int $animal_id
 * @property int $owner_id
 * @property int $recipient_id
 * @property \Cake\I18n\Date $date_debut
 * @property \Cake\I18n\Date $date_fin
 * @property string|null $lieu_garde
 * @property string|null $consignes
 * @property string $statut
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\Animal $animal
 * @property \App\Model\Entity\User $owner
 * @property \App\Model\Entity\User $recipient
 * @property \App\Model\Entity\Review $review
 */
class CareRequest extends Entity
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
        'recipient_id' => true,
        'date_debut' => true,
        'date_fin' => true,
        'lieu_garde' => true,
        'consignes' => true,
        'statut' => true,
        'created_at' => true,
        'updated_at' => true,
        'animal' => true,
        'owner' => true,
        'recipient' => true,
        'review' => true,
    ];
}
