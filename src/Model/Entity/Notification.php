<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Notification Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string $titre
 * @property string|null $corps
 * @property string|null $entity_type
 * @property int|null $entity_id
 * @property bool $lu
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\User $user
 */
class Notification extends Entity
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
        'user_id' => true,
        'type' => true,
        'titre' => true,
        'corps' => true,
        'entity_type' => true,
        'entity_id' => true,
        'lu' => true,
        'created_at' => true,
        'user' => true,
    ];
}
