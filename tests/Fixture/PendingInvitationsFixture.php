<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PendingInvitationsFixture
 */
class PendingInvitationsFixture extends TestFixture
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
                'email' => 'Lorem ipsum dolor sit amet',
                'token' => 'Lorem ipsum dolor sit amet',
                'animal_id' => 1,
                'invited_by' => 1,
                'permissions' => '',
                'expires_at' => '2026-06-13 20:45:22',
                'created_at' => '2026-06-13 20:45:22',
            ],
        ];
        parent::init();
    }
}
