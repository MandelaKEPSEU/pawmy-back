<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Review Entity
 *
 * @property int $id
 * @property int $care_request_id
 * @property int $author_id
 * @property int $note
 * @property string|null $commentaire
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\CareRequest $care_request
 * @property \App\Model\Entity\User $author
 */
class Review extends Entity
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
        'care_request_id' => true,
        'author_id' => true,
        'note' => true,
        'commentaire' => true,
        'created_at' => true,
        'care_request' => true,
        'author' => true,
    ];
}
