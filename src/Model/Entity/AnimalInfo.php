<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AnimalInfo Entity
 *
 * @property int $id
 * @property int $animal_id
 * @property string $type
 * @property string $titre
 * @property string|null $description
 * @property \Cake\I18n\Date|null $date_info
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\Animal $animal
 */
class AnimalInfo extends Entity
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
        'type' => true,
        'titre' => true,
        'description' => true,
        'date_info' => true,
        'created_at' => true,
        'updated_at' => true,
        'animal' => true,
    ];
}
