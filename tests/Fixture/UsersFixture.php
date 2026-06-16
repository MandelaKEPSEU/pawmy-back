<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersFixture
 */
class UsersFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'nom' => 'Lorem ipsum dolor sit amet',
                'prenom' => 'Lorem ipsum dolor sit amet',
                'email' => 'Lorem ipsum dolor sit amet',
                'password' => 'Lorem ipsum dolor sit amet',
                'telephone' => 'Lorem ipsum dolor ',
                'pays' => '',
                'two_fa_enabled' => 1,
                'email_verified_at' => '2026-06-13 20:44:32',
                'newsletter_optin' => 1,
                'statut' => 'Lorem ipsum dolor sit amet',
                'deleted_at' => '2026-06-13 20:44:32',
                'created_at' => '2026-06-13 20:44:32',
                'updated_at' => '2026-06-13 20:44:32',
            ],
        ];
        parent::init();
    }
}
