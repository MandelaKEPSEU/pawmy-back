<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PendingInvitations Model
 *
 * @property \App\Model\Table\AnimalsTable&\Cake\ORM\Association\BelongsTo $Animals
 *
 * @method \App\Model\Entity\PendingInvitation newEmptyEntity()
 * @method \App\Model\Entity\PendingInvitation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PendingInvitation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PendingInvitation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PendingInvitation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PendingInvitation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PendingInvitation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PendingInvitation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PendingInvitation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PendingInvitation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PendingInvitation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PendingInvitation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PendingInvitation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PendingInvitation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PendingInvitation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PendingInvitation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PendingInvitation> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PendingInvitationsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('pending_invitations');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->belongsTo('Animals', [
            'foreignKey' => 'animal_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('token')
            ->maxLength('token', 64)
            ->requirePresence('token', 'create')
            ->notEmptyString('token')
            ->add('token', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->notEmptyString('animal_id');

        $validator
            ->requirePresence('invited_by', 'create')
            ->notEmptyString('invited_by');

        $validator
            ->requirePresence('permissions', 'create')
            ->notEmptyString('permissions');

        $validator
            ->dateTime('expires_at')
            ->requirePresence('expires_at', 'create')
            ->notEmptyDateTime('expires_at');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['token']), ['errorField' => 'token']);
        $rules->add($rules->existsIn(['animal_id'], 'Animals'), ['errorField' => 'animal_id']);

        return $rules;
    }
}
