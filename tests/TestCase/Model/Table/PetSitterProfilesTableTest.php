<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PetSitterProfilesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PetSitterProfilesTable Test Case
 */
class PetSitterProfilesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PetSitterProfilesTable
     */
    protected $PetSitterProfiles;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PetSitterProfiles',
        'app.Users',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('PetSitterProfiles') ? [] : ['className' => PetSitterProfilesTable::class];
        $this->PetSitterProfiles = $this->getTableLocator()->get('PetSitterProfiles', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PetSitterProfiles);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PetSitterProfilesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PetSitterProfilesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
