<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AnimalPhotos Model
 *
 * @property \App\Model\Table\AnimalsTable&\Cake\ORM\Association\BelongsTo $Animals
 *
 * @method \App\Model\Entity\AnimalPhoto newEmptyEntity()
 * @method \App\Model\Entity\AnimalPhoto newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AnimalPhoto> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AnimalPhoto get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AnimalPhoto findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AnimalPhoto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AnimalPhoto> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AnimalPhoto|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AnimalPhoto saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalPhoto>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalPhoto> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalPhoto>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AnimalPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AnimalPhoto> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AnimalPhotosTable extends Table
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

        $this->setTable('animal_photos');
        $this->setDisplayField('url');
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
            ->requirePresence('uploaded_by', 'create')
            ->notEmptyString('uploaded_by');

        $validator
            ->scalar('url')
            ->maxLength('url', 500)
            ->requirePresence('url', 'create')
            ->notEmptyString('url');

        $validator
            ->scalar('type_mime')
            ->maxLength('type_mime', 100)
            ->requirePresence('type_mime', 'create')
            ->notEmptyString('type_mime');

        $validator
            ->nonNegativeInteger('taille_octets')
            ->requirePresence('taille_octets', 'create')
            ->notEmptyString('taille_octets');

        $validator
            ->boolean('is_profile')
            ->notEmptyString('is_profile');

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
        $rules->add($rules->existsIn(['animal_id'], 'Animals'), ['errorField' => 'animal_id']);

        return $rules;
    }
}
