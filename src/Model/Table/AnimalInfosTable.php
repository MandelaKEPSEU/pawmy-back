<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AnimalInfos Model
 *
 * @property \App\Model\Table\AnimalsTable&\Cake\ORM\Association\BelongsTo $Animals
 *
 * @method \App\Model\Entity\AnimalInfo newEmptyEntity()
 * @method \App\Model\Entity\AnimalInfo newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AnimalInfo> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AnimalInfo get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AnimalInfo findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AnimalInfo patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AnimalInfo> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AnimalInfo|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AnimalInfo saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalInfo>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalInfo>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalInfo>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalInfo> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalInfo>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalInfo>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalInfo>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalInfo> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AnimalInfosTable extends Table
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

        $this->setTable('animal_infos');
        $this->setDisplayField('type');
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
            ->notEmptyString('animal_id');

        $validator
            ->scalar('type')
            ->requirePresence('type', 'create')
            ->notEmptyString('type');

        $validator
            ->scalar('titre')
            ->maxLength('titre', 100)
            ->requirePresence('titre', 'create')
            ->notEmptyString('titre');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->date('date_info')
            ->allowEmptyDate('date_info');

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

        return $rules;
    }
}
