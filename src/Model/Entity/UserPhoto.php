<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserPhoto Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $url
 * @property string $type_mime
 * @property int $taille_octets
 * @property bool $is_profile
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\User $user
 */
class UserPhoto extends Entity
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
        'url' => true,
        'type_mime' => true,
        'taille_octets' => true,
        'is_profile' => true,
        'created_at' => true,
        'user' => true,
    ];
}
