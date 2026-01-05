<?php

namespace App\Controllers;

class FileServe extends BaseController
{
    /**
     * Serve uploaded files from writable directory
     * URL: /uploads/{type}/{filename}
     */
    public function serveFile($type, $filename)
    {
        // Sanitize input
        $type = preg_replace('/[^a-zA-Z0-9_-]/', '', $type);
        $filename = basename($filename);
        
        // Build file path
        $filePath = WRITEPATH . 'uploads/' . $type . '/' . $filename;
        
        // Check if file exists
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Get file extension
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        // Set content type based on extension
        $contentTypes = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
        ];
        
        $contentType = $contentTypes[$ext] ?? 'application/octet-stream';
        
        // Send headers and file
        return $this->response
            ->setHeader('Content-Type', $contentType)
            ->setHeader('Content-Length', filesize($filePath))
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($filePath));
    }
}
