<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AnimalsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AnimalsTable Test Case
 */
class AnimalsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AnimalsTable
     */
    protected $Animals;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Animals',
        'app.Owners',
        'app.Species',
        'app.Breeds',
        'app.AccessShares',
        'app.AnimalInfos',
        'app.AnimalPhotos',
        'app.CareRequests',
        'app.Documents',
        'app.Events',
        'app.PendingInvitations',
        'app.Reminders',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Animals') ? [] : ['className' => AnimalsTable::class];
        $this->Animals = $this->getTableLocator()->get('Animals', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Animals);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AnimalsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AnimalsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
