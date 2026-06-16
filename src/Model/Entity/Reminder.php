<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Reminder Entity
 *
 * @property int $id
 * @property int $animal_id
 * @property int $user_id
 * @property int|null $event_id
 * @property string $titre
 * @property string|null $description
 * @property \Cake\I18n\DateTime $date_rappel
 * @property string $type
 * @property string $statut
 * @property string $recurrence
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\Animal $animal
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Event $event
 */
class Reminder extends Entity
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
        'user_id' => true,
        'event_id' => true,
        'titre' => true,
        'description' => true,
        'date_rappel' => true,
        'type' => true,
        'statut' => true,
        'recurrence' => true,
        'created_at' => true,
        'updated_at' => true,
        'animal' => true,
        'user' => true,
        'event' => true,
    ];
}
