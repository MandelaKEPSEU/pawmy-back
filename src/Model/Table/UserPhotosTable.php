<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UserPhotos Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\UserPhoto newEmptyEntity()
 * @method \App\Model\Entity\UserPhoto newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\UserPhoto> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UserPhoto get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\UserPhoto findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\UserPhoto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\UserPhoto> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\UserPhoto|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\UserPhoto saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\UserPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserPhoto>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UserPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserPhoto> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UserPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserPhoto>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UserPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserPhoto> deleteManyOrFail(iterable $entities, array $options = [])
 */
class UserPhotosTable extends Table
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

        $this->setTable('user_photos');
        $this->setDisplayField('url');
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
            ->notEmptyString('user_id');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
