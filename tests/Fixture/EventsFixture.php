<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EventsFixture
 */
class EventsFixture extends TestFixture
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
                'created_by' => 1,
                'type' => 'Lorem ipsum dolor sit amet',
                'titre' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'date_evenement' => '2026-06-13',
                'statut' => 'Lorem ipsum dolor sit amet',
                'created_at' => '2026-06-13 20:45:20',
                'updated_at' => '2026-06-13 20:45:20',
            ],
        ];
        parent::init();
    }
}
