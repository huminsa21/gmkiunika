<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class SecureController extends Controller
{
    public function __construct()
    {
        helper('url_encrypt');
    }

    public function handle($encrypted)
    {
        try {
            // URL decode and make it URL-safe base64 compatible
            $encrypted = urldecode($encrypted);
            
            // Convert URL-safe base64 back to regular base64
            $encrypted = str_replace(['-', '_'], ['+', '/'], $encrypted);
            
            // Add padding if needed
            $encrypted = str_pad($encrypted, strlen($encrypted) % 4, '=', STR_PAD_RIGHT);

            // Check if encryption key is available
            $config = config('Encryption');
            if (empty($config->key)) {
                // If no encryption key, try simple base64 decode as fallback
                $fallback = base64_decode($encrypted);
                if ($fallback && strpos($fallback, '/') !== false) {
                    return redirect()->to($fallback);
                }
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            // Dekripsi URL
            $decrypted = decrypt_url($encrypted);
            
            if ($decrypted === false) {
                // Try fallback with simple base64
                $fallback = base64_decode($encrypted);
                if ($fallback && strpos($fallback, '/') !== false) {
                    return redirect()->to($fallback);
                }
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            // Redirect ke URL asli
            return redirect()->to($decrypted);
            
        } catch (\Exception $e) {
            // Log error for debugging
            log_message('error', 'SecureController error: ' . $e->getMessage());
            
            // Try to decode as simple base64 for fallback
            try {
                $encrypted = str_replace(['-', '_'], ['+', '/'], $encrypted);
                $encrypted = str_pad($encrypted, strlen($encrypted) % 4, '=', STR_PAD_RIGHT);
                $fallback = base64_decode($encrypted);
                
                if ($fallback && strpos($fallback, '/') !== false) {
                    return redirect()->to($fallback);
                }
            } catch (\Exception $fallbackError) {
                // If all fails, redirect to dashboard or show 404
                if (session()->get('isLoggedIn')) {
                    return redirect()->to('/dashboard')->with('error', 'URL tidak valid atau sudah kadaluarsa.');
                }
            }
            
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}
