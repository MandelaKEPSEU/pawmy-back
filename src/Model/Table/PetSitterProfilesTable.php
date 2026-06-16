<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PetSitterProfiles Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\PetSitterProfile newEmptyEntity()
 * @method \App\Model\Entity\PetSitterProfile newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PetSitterProfile> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PetSitterProfile get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PetSitterProfile findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PetSitterProfile patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PetSitterProfile> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PetSitterProfile|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PetSitterProfile saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PetSitterProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PetSitterProfile>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PetSitterProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PetSitterProfile> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PetSitterProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PetSitterProfile>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PetSitterProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PetSitterProfile> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PetSitterProfilesTable extends Table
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

        $this->setTable('pet_sitter_profiles');
        $this->setDisplayField('validation_status');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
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
            ->notEmptyString('user_id')
            ->add('user_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('experience')
            ->allowEmptyString('experience');

        $validator
            ->boolean('service_home_boarding')
            ->notEmptyString('service_home_boarding');

        $validator
            ->boolean('service_promenade')
            ->notEmptyString('service_promenade');

        $validator
            ->boolean('service_visite')
            ->notEmptyString('service_visite');

        $validator
            ->scalar('disponibilites')
            ->allowEmptyString('disponibilites');

        $validator
            ->scalar('zone_geographique')
            ->maxLength('zone_geographique', 255)
            ->allowEmptyString('zone_geographique');

        $validator
            ->scalar('animaux_acceptes')
            ->allowEmptyString('animaux_acceptes');

        $validator
            ->scalar('validation_status')
            ->notEmptyString('validation_status');

        $validator
            ->allowEmptyString('validated_by');

        $validator
            ->dateTime('validated_at')
            ->allowEmptyDateTime('validated_at');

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
        $rules->add($rules->isUnique(['user_id']), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
