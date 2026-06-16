<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AnimalsFixture
 */
class AnimalsFixture extends TestFixture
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
                'owner_id' => 1,
                'species_id' => 1,
                'breed_id' => 1,
                'nom' => 'Lorem ipsum dolor sit amet',
                'date_naissance' => '2026-06-13',
                'sexe' => 'Lorem ipsum dolor sit amet',
                'poids' => 1.5,
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created_at' => '2026-06-13 20:45:19',
                'updated_at' => '2026-06-13 20:45:19',
                'deleted_at' => '2026-06-13 20:45:19',
            ],
        ];
        parent::init();
    }
}
