<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AccessShares Model
 *
 * @property \App\Model\Table\AnimalsTable&\Cake\ORM\Association\BelongsTo $Animals
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Owners
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Guests
 * @property \App\Model\Table\PendingInvitationsTable&\Cake\ORM\Association\BelongsTo $Invitations
 *
 * @method \App\Model\Entity\AccessShare newEmptyEntity()
 * @method \App\Model\Entity\AccessShare newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AccessShare> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AccessShare get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AccessShare findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AccessShare patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AccessShare> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AccessShare|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AccessShare saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AccessShare>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AccessShare>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AccessShare>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AccessShare> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AccessShare>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AccessShare>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AccessShare>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AccessShare> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AccessSharesTable extends Table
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

        $this->setTable('access_shares');
        $this->setDisplayField('duree_type');
        $this->setPrimaryKey('id');

        $this->belongsTo('Animals', [
            'foreignKey' => 'animal_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Owners', [
            'foreignKey' => 'owner_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Guests', [
            'foreignKey' => 'guest_id',
            'className' => 'Users',
        ]);
        $this->belongsTo('Invitations', [
            'foreignKey' => 'invitation_id',
            'className' => 'PendingInvitations',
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
            ->notEmptyString('animal_id');

        $validator
            ->notEmptyString('owner_id');

        $validator
            ->allowEmptyString('guest_id');

        $validator
            ->allowEmptyString('invitation_id');

        $validator
            ->boolean('perm_lecture')
            ->notEmptyString('perm_lecture');

        $validator
            ->boolean('perm_notes')
            ->notEmptyString('perm_notes');

        $validator
            ->boolean('perm_documents')
            ->notEmptyString('perm_documents');

        $validator
            ->boolean('perm_rappels')
            ->notEmptyString('perm_rappels');

        $validator
            ->boolean('perm_modification')
            ->notEmptyString('perm_modification');

        $validator
            ->scalar('duree_type')
            ->notEmptyString('duree_type');

        $validator
            ->dateTime('date_expiration')
            ->allowEmptyDateTime('date_expiration');

        $validator
            ->scalar('statut')
            ->notEmptyString('statut');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->notEmptyDateTime('updated_at');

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
        $rules->add($rules->existsIn(['animal_id'], 'Animals'), ['errorField' => 'animal_id']);
        $rules->add($rules->existsIn(['owner_id'], 'Owners'), ['errorField' => 'owner_id']);
        $rules->add($rules->existsIn(['guest_id'], 'Guests'), ['errorField' => 'guest_id']);
        $rules->add($rules->existsIn(['invitation_id'], 'Invitations'), ['errorField' => 'invitation_id']);

        return $rules;
    }
}
