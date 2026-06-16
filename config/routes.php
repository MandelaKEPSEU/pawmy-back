<?php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $builder->connect('/pages/*', 'Pages::display');

        $builder->post('/api/register', ['prefix' => 'Api', 'controller' => 'Auth', 'action' => 'register']);
        $builder->post('/api/login', ['prefix' => 'Api', 'controller' => 'Auth', 'action' => 'login']);
        $builder->get('/api/me', ['prefix' => 'Api', 'controller' => 'Auth', 'action' => 'me']);

        $builder->get('/api/animals', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'index']);
        $builder->get('/api/animals/:id', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'view'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->get('/api/animal', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'view']);
        $builder->post('/api/animals', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'add']);
        $builder->put('/api/animals/:id', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'edit'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->get('/api/animals/view/:id', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'view'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->delete('/api/animals/:id', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'delete'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->put('/api/animals', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'edit']);
        $builder->delete('/api/animals', ['prefix' => 'Api', 'controller' => 'Animals', 'action' => 'delete']);

        $builder->get('/api/animal-infos', ['prefix' => 'Api', 'controller' => 'AnimalInfos', 'action' => 'index']);
        $builder->post('/api/animal-infos', ['prefix' => 'Api', 'controller' => 'AnimalInfos', 'action' => 'add']);
        $builder->put('/api/animal-infos', ['prefix' => 'Api', 'controller' => 'AnimalInfos', 'action' => 'edit']);
        $builder->delete('/api/animal-infos', ['prefix' => 'Api', 'controller' => 'AnimalInfos', 'action' => 'delete']);

        $builder->get('/api/reminders', ['prefix' => 'Api', 'controller' => 'Reminders', 'action' => 'index']);
        $builder->post('/api/reminders', ['prefix' => 'Api', 'controller' => 'Reminders', 'action' => 'add']);
        $builder->put('/api/reminders', ['prefix' => 'Api', 'controller' => 'Reminders', 'action' => 'edit']);
        $builder->delete('/api/reminders', ['prefix' => 'Api', 'controller' => 'Reminders', 'action' => 'delete']);

        $builder->get('/api/events', ['prefix' => 'Api', 'controller' => 'Events', 'action' => 'index']);
        $builder->post('/api/events', ['prefix' => 'Api', 'controller' => 'Events', 'action' => 'add']);
        $builder->put('/api/events', ['prefix' => 'Api', 'controller' => 'Events', 'action' => 'edit']);
        $builder->delete('/api/events', ['prefix' => 'Api', 'controller' => 'Events', 'action' => 'delete']);

        $builder->get('/api/documents', ['prefix' => 'Api', 'controller' => 'Documents', 'action' => 'index']);
        $builder->post('/api/documents', ['prefix' => 'Api', 'controller' => 'Documents', 'action' => 'add']);
        $builder->delete('/api/documents', ['prefix' => 'Api', 'controller' => 'Documents', 'action' => 'delete']);

        $builder->get('/api/animal-photos', ['prefix' => 'Api', 'controller' => 'AnimalPhotos', 'action' => 'index']);
        $builder->post('/api/animal-photos', ['prefix' => 'Api', 'controller' => 'AnimalPhotos', 'action' => 'add']);
        $builder->delete('/api/animal-photos', ['prefix' => 'Api', 'controller' => 'AnimalPhotos', 'action' => 'delete']);

        $builder->get('/api/notifications', ['prefix' => 'Api', 'controller' => 'Notifications', 'action' => 'index']);
        $builder->put('/api/notifications/read', ['prefix' => 'Api', 'controller' => 'Notifications', 'action' => 'markAsRead']);

        $builder->get('/api/care-requests', ['prefix' => 'Api', 'controller' => 'CareRequests', 'action' => 'index']);
        $builder->post('/api/care-requests', ['prefix' => 'Api', 'controller' => 'CareRequests', 'action' => 'add']);
        $builder->put('/api/care-requests/respond', ['prefix' => 'Api', 'controller' => 'CareRequests', 'action' => 'respond']);

        $builder->get('/api/pet-sitter-profile', ['prefix' => 'Api', 'controller' => 'PetSitterProfiles', 'action' => 'view']);
        $builder->post('/api/pet-sitter-profile', ['prefix' => 'Api', 'controller' => 'PetSitterProfiles', 'action' => 'saveProfile']);

        $builder->post('/api/reviews', ['prefix' => 'Api', 'controller' => 'Reviews', 'action' => 'add']);
        $builder->post('/api/upload', ['prefix' => 'Api', 'controller' => 'Upload', 'action' => 'upload']);

        $builder->get('/api/access-shares', ['prefix' => 'Api', 'controller' => 'AccessShares', 'action' => 'index']);
        $builder->post('/api/access-shares', ['prefix' => 'Api', 'controller' => 'AccessShares', 'action' => 'add']);
        $builder->put('/api/access-shares/revoke', ['prefix' => 'Api', 'controller' => 'AccessShares', 'action' => 'revoke']);
    });
};