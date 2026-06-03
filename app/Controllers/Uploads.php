<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Uploads extends BaseController
{
    public function avatar(string $filename): ResponseInterface
    {
        return $this->serveFile('avatars', $filename);
    }

    public function post(string $filename): ResponseInterface
    {
        return $this->serveFile('posts', $filename);
    }

    protected function serveFile(string $folder, string $filename): ResponseInterface
    {
        $filename = basename($filename);
        $path     = WRITEPATH . 'uploads/' . $folder . '/' . $filename;

        if (! is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setBody(file_get_contents($path));
    }
}
