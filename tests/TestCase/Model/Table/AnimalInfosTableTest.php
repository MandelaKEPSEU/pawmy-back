<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AnimalInfosTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AnimalInfosTable Test Case
 */
class AnimalInfosTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AnimalInfosTable
     */
    protected $AnimalInfos;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.AnimalInfos',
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
        $config = $this->getTableLocator()->exists('AnimalInfos') ? [] : ['className' => AnimalInfosTable::class];
        $this->AnimalInfos = $this->getTableLocator()->get('AnimalInfos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AnimalInfos);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AnimalInfosTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AnimalInfosTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
