<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PendingInvitation Entity
 *
 * @property int $id
 * @property string $email
 * @property string $token
 * @property int $animal_id
 * @property int $invited_by
 * @property array $permissions
 * @property \Cake\I18n\DateTime $expires_at
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\Animal $animal
 */
class PendingInvitation extends Entity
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
        'email' => true,
        'token' => true,
        'animal_id' => true,
        'invited_by' => true,
        'permissions' => true,
        'expires_at' => true,
        'created_at' => true,
        'animal' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'token',
    ];
}
