<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Animals Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Owners
 * @property \App\Model\Table\SpeciesTable&\Cake\ORM\Association\BelongsTo $Species
 * @property \App\Model\Table\BreedsTable&\Cake\ORM\Association\BelongsTo $Breeds
 * @property \App\Model\Table\AccessSharesTable&\Cake\ORM\Association\HasMany $AccessShares
 * @property \App\Model\Table\AnimalInfosTable&\Cake\ORM\Association\HasMany $AnimalInfos
 * @property \App\Model\Table\AnimalPhotosTable&\Cake\ORM\Association\HasMany $AnimalPhotos
 * @property \App\Model\Table\CareRequestsTable&\Cake\ORM\Association\HasMany $CareRequests
 * @property \App\Model\Table\DocumentsTable&\Cake\ORM\Association\HasMany $Documents
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\HasMany $Events
 * @property \App\Model\Table\PendingInvitationsTable&\Cake\ORM\Association\HasMany $PendingInvitations
 * @property \App\Model\Table\RemindersTable&\Cake\ORM\Association\HasMany $Reminders
 *
 * @method \App\Model\Entity\Animal newEmptyEntity()
 * @method \App\Model\Entity\Animal newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Animal> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Animal get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Animal findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Animal patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Animal> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Animal|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Animal saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Animal>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Animal>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Animal>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Animal> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Animal>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Animal>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Animal>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Animal> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AnimalsTable extends Table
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

        $this->setTable('animals');
        $this->setDisplayField('nom');
        $this->setPrimaryKey('id');

        $this->belongsTo('Owners', [
            'foreignKey' => 'owner_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Species', [
            'foreignKey' => 'species_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Breeds', [
            'foreignKey' => 'breed_id',
        ]);
        $this->hasMany('AccessShares', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('AnimalInfos', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('AnimalPhotos', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('CareRequests', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('Documents', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('Events', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('PendingInvitations', [
            'foreignKey' => 'animal_id',
        ]);
        $this->hasMany('Reminders', [
            'foreignKey' => 'animal_id',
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
            ->notEmptyString('owner_id');

        $validator
            ->notEmptyString('species_id');

        $validator
            ->allowEmptyString('breed_id');

        $validator
            ->scalar('nom')
            ->maxLength('nom', 50)
            ->requirePresence('nom', 'create')
            ->notEmptyString('nom');

        $validator
            ->date('date_naissance')
            ->allowEmptyDate('date_naissance');

        $validator
            ->scalar('sexe')
            ->notEmptyString('sexe');

        $validator
            ->decimal('poids')
            ->allowEmptyString('poids');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->notEmptyDateTime('updated_at');

        $validator
            ->dateTime('deleted_at')
            ->allowEmptyDateTime('deleted_at');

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
        $rules->add($rules->existsIn(['owner_id'], 'Owners'), ['errorField' => 'owner_id']);
        $rules->add($rules->existsIn(['species_id'], 'Species'), ['errorField' => 'species_id']);
        $rules->add($rules->existsIn(['breed_id'], 'Breeds'), ['errorField' => 'breed_id']);

        return $rules;
    }
}
