<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;
use Firebase\JWT\JWT;

class AuthController extends ApiController
{
    public function register()
    {
        $this->request->allowMethod(['post']);

        $data = $this->request->getData();
        $usersTable = $this->fetchTable('Users');

        if (
            empty($data['nom']) ||
            empty($data['prenom']) ||
            empty($data['email']) ||
            empty($data['password'])
        ) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Nom, prénom, email et mot de passe sont requis.'
            ], 400);
        }

        $existingUser = $usersTable
            ->find()
            ->where(['email' => $data['email']])
            ->first();

        if ($existingUser) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Un compte existe déjà avec cette adresse email.'
            ], 409);
        }

        $user = $usersTable->newEntity([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'password' => $data['password'],
            'telephone' => $data['telephone'] ?? null,
            'pays' => $data['pays'] ?? 'FR',
            'newsletter_optin' => $data['newsletter_optin'] ?? false,
            'statut' => 'actif',
            'created_at' => new DateTime(),
            'updated_at' => new DateTime(),
        ]);

        if (!$usersTable->save($user)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Erreur lors de la création du compte.',
                'errors' => $user->getErrors()
            ], 422);
        }

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Compte créé avec succès.',
            'user' => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'email' => $user->email,
            ]
        ], 201);
    }

    public function login()
    {
        $this->request->allowMethod(['post']);

        $data = $this->request->getData();

        if (
            empty($data['email']) ||
            empty($data['password'])
        ) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Email et mot de passe requis.'
            ], 400);
        }

        $usersTable = $this->fetchTable('Users');

        $user = $usersTable
            ->find()
            ->where([
                'email' => $data['email'],
                'statut' => 'actif'
            ])
            ->first();

        if (
            !$user ||
            !password_verify($data['password'], $user->password)
        ) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Identifiants incorrects.'
            ], 401);
        }

        $payload = [
            'iss' => 'pawmy-api',
            'iat' => time(),
            'exp' => time() + (int)env('JWT_EXPIRE', 86400),
            'user' => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'email' => $user->email,
            ]
        ];

        $token = JWT::encode(
            $payload,
            $this->getJwtSecret(),
            'HS256'
        );

        return $this->jsonResponse([
            'success' => true,
            'message' => 'Connexion réussie.',
            'token' => $token,
            'user' => $payload['user']
        ]);
    }

    public function me()
    {
        $this->request->allowMethod(['get']);

        $user = $this->getUserFromToken();

        if (!$user) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Token absent ou invalide.'
            ], 401);
        }

        return $this->jsonResponse([
            'success' => true,
            'user' => $user
        ]);
    }
}