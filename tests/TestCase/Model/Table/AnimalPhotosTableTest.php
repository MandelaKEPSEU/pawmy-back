<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AnimalPhotosTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AnimalPhotosTable Test Case
 */
class AnimalPhotosTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AnimalPhotosTable
     */
    protected $AnimalPhotos;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.AnimalPhotos',
        'app.Animals',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('AnimalPhotos') ? [] : ['className' => AnimalPhotosTable::class];
        $this->AnimalPhotos = $this->getTableLocator()->get('AnimalPhotos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AnimalPhotos);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AnimalPhotosTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AnimalPhotosTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
