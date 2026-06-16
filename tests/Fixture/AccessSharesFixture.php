<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AccessSharesFixture
 */
class AccessSharesFixture extends TestFixture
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
                'animal_id' => 1,
                'owner_id' => 1,
                'guest_id' => 1,
                'invitation_id' => 1,
                'perm_lecture' => 1,
                'perm_notes' => 1,
                'perm_documents' => 1,
                'perm_rappels' => 1,
                'perm_modification' => 1,
                'duree_type' => 'Lorem ipsum dolor sit amet',
                'date_expiration' => '2026-06-13 20:45:21',
                'statut' => 'Lorem ipsum dolor sit amet',
                'created_at' => '2026-06-13 20:45:21',
                'updated_at' => '2026-06-13 20:45:21',
            ],
        ];
        parent::init();
    }
}
