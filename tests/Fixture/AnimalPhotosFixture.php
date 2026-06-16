<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AnimalPhotosFixture
 */
class AnimalPhotosFixture extends TestFixture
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
                'uploaded_by' => 1,
                'url' => 'Lorem ipsum dolor sit amet',
                'type_mime' => 'Lorem ipsum dolor sit amet',
                'taille_octets' => 1,
                'is_profile' => 1,
                'created_at' => '2026-06-13 20:45:24',
            ],
        ];
        parent::init();
    }
}
