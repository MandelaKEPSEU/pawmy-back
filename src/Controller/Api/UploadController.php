<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\I18n\DateTime;

class UploadController extends ApiController
{
    public function upload()
    {
        $user = $this->getUserFromToken();
        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Token invalide.'], 401);
        }

        $file = $this->request->getUploadedFile('file');

        if (!$file || $file->getError() !== UPLOAD_ERR_OK) {
            return $this->jsonResponse(['success' => false, 'message' => 'Aucun fichier recu.'], 400);
        }

        $allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        if (!in_array($file->getClientMediaType(), $allowedTypes)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Type de fichier non autorise.'], 400);
        }

        $maxSize = 10 * 1024 * 1024; // 10MB
        if ($file->getSize() > $maxSize) {
            return $this->jsonResponse(['success' => false, 'message' => 'Fichier trop volumineux (max 10MB).'], 400);
        }

        $extension = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
        $filename = uniqid('doc_', true) . '.' . $extension;
        $uploadPath = WWW_ROOT . 'uploads' . DS . $filename;

        $file->moveTo($uploadPath);

        $url = 'http://' . env('HTTP_HOST') . '/uploads/' . $filename;

        return $this->jsonResponse([
            'success' => true,
            'url' => $url,
            'filename' => $filename,
            'type_mime' => $file->getClientMediaType(),
            'taille_octets' => $file->getSize(),
        ]);
    }
}