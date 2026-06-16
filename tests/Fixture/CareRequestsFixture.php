<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CareRequestsFixture
 */
class CareRequestsFixture extends TestFixture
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
                'recipient_id' => 1,
                'date_debut' => '2026-06-13',
                'date_fin' => '2026-06-13',
                'lieu_garde' => 'Lorem ipsum dolor sit amet',
                'consignes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'statut' => 'Lorem ipsum dolor sit amet',
                'created_at' => '2026-06-13 20:45:22',
                'updated_at' => '2026-06-13 20:45:22',
            ],
        ];
        parent::init();
    }
}
