<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PetSitterProfile Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $description
 * @property string|null $experience
 * @property bool $service_home_boarding
 * @property bool $service_promenade
 * @property bool $service_visite
 * @property string|null $disponibilites
 * @property string|null $zone_geographique
 * @property string|null $animaux_acceptes
 * @property string $validation_status
 * @property int|null $validated_by
 * @property \Cake\I18n\DateTime|null $validated_at
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\User $user
 */
class PetSitterProfile extends Entity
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
        'description' => true,
        'experience' => true,
        'service_home_boarding' => true,
        'service_promenade' => true,
        'service_visite' => true,
        'disponibilites' => true,
        'zone_geographique' => true,
        'animaux_acceptes' => true,
        'validation_status' => true,
        'validated_by' => true,
        'validated_at' => true,
        'created_at' => true,
        'updated_at' => true,
        'user' => true,
    ];
}
