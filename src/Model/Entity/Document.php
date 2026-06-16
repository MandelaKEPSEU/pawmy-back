<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Document Entity
 *
 * @property int $id
 * @property int $animal_id
 * @property int $uploaded_by
 * @property string $titre
 * @property string $type
 * @property string $url
 * @property string $type_mime
 * @property int $taille_octets
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\Animal $animal
 */
class Document extends Entity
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
        'uploaded_by' => true,
        'titre' => true,
        'type' => true,
        'url' => true,
        'type_mime' => true,
        'taille_octets' => true,
        'created_at' => true,
        'animal' => true,
    ];
}
