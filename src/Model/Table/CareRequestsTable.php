<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CareRequests Model
 *
 * @property \App\Model\Table\AnimalsTable&\Cake\ORM\Association\BelongsTo $Animals
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Owners
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Recipients
 * @property \App\Model\Table\ReviewsTable&\Cake\ORM\Association\HasOne $Reviews
 *
 * @method \App\Model\Entity\CareRequest newEmptyEntity()
 * @method \App\Model\Entity\CareRequest newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CareRequest> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CareRequest get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CareRequest findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CareRequest patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CareRequest> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CareRequest|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CareRequest saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CareRequest>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CareRequest>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CareRequest>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CareRequest> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CareRequest>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CareRequest>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CareRequest>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CareRequest> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CareRequestsTable extends Table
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

        $this->setTable('care_requests');
        $this->setDisplayField('statut');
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
        $this->belongsTo('Recipients', [
            'foreignKey' => 'recipient_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
        $this->hasOne('Reviews', [
            'foreignKey' => 'care_request_id',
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
            ->notEmptyString('recipient_id');

        $validator
            ->date('date_debut')
            ->requirePresence('date_debut', 'create')
            ->notEmptyDate('date_debut');

        $validator
            ->date('date_fin')
            ->requirePresence('date_fin', 'create')
            ->notEmptyDate('date_fin');

        $validator
            ->scalar('lieu_garde')
            ->allowEmptyString('lieu_garde');

        $validator
            ->scalar('consignes')
            ->allowEmptyString('consignes');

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
        $rules->add($rules->existsIn(['recipient_id'], 'Recipients'), ['errorField' => 'recipient_id']);

        return $rules;
    }
}
