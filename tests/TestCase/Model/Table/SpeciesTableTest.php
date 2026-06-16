<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SpeciesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SpeciesTable Test Case
 */
class SpeciesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SpeciesTable
     */
    protected $Species;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Species',
        'app.Animals',
        'app.Breeds',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Species') ? [] : ['className' => SpeciesTable::class];
        $this->Species = $this->getTableLocator()->get('Species', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Species);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SpeciesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\SpeciesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
