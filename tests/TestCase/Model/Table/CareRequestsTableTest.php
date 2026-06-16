<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CareRequestsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CareRequestsTable Test Case
 */
class CareRequestsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CareRequestsTable
     */
    protected $CareRequests;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.CareRequests',
        'app.Animals',
        'app.Owners',
        'app.Recipients',
        'app.Reviews',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CareRequests') ? [] : ['className' => CareRequestsTable::class];
        $this->CareRequests = $this->getTableLocator()->get('CareRequests', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CareRequests);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\CareRequestsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\CareRequestsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
