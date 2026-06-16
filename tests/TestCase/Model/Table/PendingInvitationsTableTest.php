<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PendingInvitationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PendingInvitationsTable Test Case
 */
class PendingInvitationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PendingInvitationsTable
     */
    protected $PendingInvitations;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PendingInvitations',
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
        $config = $this->getTableLocator()->exists('PendingInvitations') ? [] : ['className' => PendingInvitationsTable::class];
        $this->PendingInvitations = $this->getTableLocator()->get('PendingInvitations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PendingInvitations);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PendingInvitationsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PendingInvitationsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
