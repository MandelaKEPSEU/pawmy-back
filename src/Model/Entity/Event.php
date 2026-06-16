<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Event Entity
 *
 * @property int $id
 * @property int $animal_id
 * @property int $created_by
 * @property string $type
 * @property string $titre
 * @property string|null $description
 * @property \Cake\I18n\Date $date_evenement
 * @property string $statut
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\Animal $animal
 * @property \App\Model\Entity\Reminder[] $reminders
 */
class Event extends Entity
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
        'created_by' => true,
        'type' => true,
        'titre' => true,
        'description' => true,
        'date_evenement' => true,
        'statut' => true,
        'created_at' => true,
        'updated_at' => true,
        'animal' => true,
        'reminders' => true,
    ];
}
