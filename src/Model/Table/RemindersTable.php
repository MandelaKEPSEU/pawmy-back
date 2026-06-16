<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Reminders Model
 *
 * @property \App\Model\Table\AnimalsTable&\Cake\ORM\Association\BelongsTo $Animals
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 *
 * @method \App\Model\Entity\Reminder newEmptyEntity()
 * @method \App\Model\Entity\Reminder newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Reminder> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Reminder get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Reminder findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Reminder patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Reminder> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Reminder|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Reminder saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Reminder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reminder>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Reminder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reminder> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Reminder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reminder>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Reminder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reminder> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RemindersTable extends Table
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

        $this->setTable('reminders');
        $this->setDisplayField('titre');
        $this->setPrimaryKey('id');

        $this->belongsTo('Animals', [
            'foreignKey' => 'animal_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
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
            ->notEmptyString('user_id');

        $validator
            ->allowEmptyString('event_id');

        $validator
            ->scalar('titre')
            ->maxLength('titre', 150)
            ->requirePresence('titre', 'create')
            ->notEmptyString('titre');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->dateTime('date_rappel')
            ->requirePresence('date_rappel', 'create')
            ->notEmptyDateTime('date_rappel');

        $validator
            ->scalar('type')
            ->notEmptyString('type');

        $validator
            ->scalar('statut')
            ->notEmptyString('statut');

        $validator
            ->scalar('recurrence')
            ->notEmptyString('recurrence');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['event_id'], 'Events'), ['errorField' => 'event_id']);

        return $rules;
    }
}
