<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string $password
 * @property string|null $telephone
 * @property string $pays
 * @property bool $two_fa_enabled
 * @property \Cake\I18n\DateTime|null $email_verified_at
 * @property bool $newsletter_optin
 * @property string $statut
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\PetSitterProfile $pet_sitter_profile
 * @property \App\Model\Entity\Notification[] $notifications
 * @property \App\Model\Entity\Reminder[] $reminders
 * @property \App\Model\Entity\UserPhoto[] $user_photos
 * @property \App\Model\Entity\UserRole[] $user_roles
 */
class User extends Entity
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
        'nom' => true,
        'prenom' => true,
        'email' => true,
        'password' => true,
        'telephone' => true,
        'pays' => true,
        'two_fa_enabled' => true,
        'email_verified_at' => true,
        'newsletter_optin' => true,
        'statut' => true,
        'deleted_at' => true,
        'created_at' => true,
        'updated_at' => true,
        'pet_sitter_profile' => true,
        'notifications' => true,
        'reminders' => true,
        'user_photos' => true,
        'user_roles' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    protected function _setPassword(?string $password): ?string
    {
        if ($password === null || $password === '') {
            return null;
        }

        return password_hash($password, PASSWORD_DEFAULT);
    }
}
