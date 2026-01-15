<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * AES-128 Encryption Helper
 * Provides secure encryption/decryption for sensitive data
 * 
 * @author  Your Name
 * @version 1.0
 */

/**
 * Encrypt data using AES-128-CBC
 * 
 * @param string $data Data to encrypt
 * @return string|false Base64 encoded encrypted data or false on failure
 */
function aes_encrypt($data) 
{
    // Validate input
    if (empty($data) || !is_string($data)) {
        return false;
    }
    
    $key = 'panduekawardhana'; // 16 characters for AES-128
    
    // Generate random IV
    $iv = openssl_random_pseudo_bytes(16);
    
    // Encrypt data
    $encrypted = openssl_encrypt($data, 'AES-128-CBC', $key, 0, $iv);
    
    if ($encrypted === false) {
        log_message('error', 'AES encryption failed');
        return false;
    }
    
    // Return IV + encrypted data, base64 encoded
    return base64_encode($iv . $encrypted);
}

/**
 * Decrypt data using AES-128-CBC
 * 
 * @param string $encrypted_data Base64 encoded encrypted data
 * @return string|false Decrypted data or false on failure
 */
function aes_decrypt($encrypted_data) 
{
    // Validate input
    if (empty($encrypted_data) || !is_string($encrypted_data)) {
        return false;
    }
    $key = 'panduekawardhana'; // Must match encryption key
    try {
        // Decode base64
        $data = base64_decode($encrypted_data, true);
        
        if ($data === false || strlen($data) < 16) {
            log_message('error', 'Invalid encrypted data format');
            return false;
        }
        // Extract IV and encrypted content
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);   
        // Decrypt data
        $decrypted = openssl_decrypt($encrypted, 'AES-128-CBC', $key, 0, $iv);
        
        if ($decrypted === false) {
            log_message('error', 'AES decryption failed');
            return false;
        }
        return $decrypted;
        
    } catch (Exception $e) {
        log_message('error', 'Decryption exception: ' . $e->getMessage());
        return false;
    }
}

/**
 * Check if data is encrypted (basic validation)
 * 
 * @param string $data Data to check
 * @return bool True if appears to be encrypted
 */
function is_encrypted($data) 
{
    if (empty($data) || !is_string($data)) {
        return false;
    }
    
    // Check if it's valid base64 and has minimum length
    $decoded = base64_decode($data, true);
    return $decoded !== false && strlen($decoded) >= 16;
}

/**
 * Safe decrypt with fallback
 * Returns original data if decryption fails (for migration purposes)
 * 
 * @param string $data Data to decrypt
 * @return string Decrypted data or original data if not encrypted
 */
function safe_decrypt($data) 
{
    if (empty($data)) {
        return $data;
    }
    
    // Check if data appears to be encrypted
    if (!is_encrypted($data)) {
        return $data; // Return as-is if not encrypted
    }
    
    $decrypted = aes_decrypt($data);
    
    // Return decrypted data or original if decryption failed
    return $decrypted !== false ? $decrypted : $data;
}
/**
 * Enkripsi data menggunakan OpenSSL
 * 
 * @param string $data Data yang akan dienkripsi
 * @param string $method Metode enkripsi
 * @param string $key Kunci enkripsi
 * @param int $options Opsi untuk openssl_encrypt
 * @param string $iv Vektor inisialisasi
 * @return string|false Data yang telah dienkripsi atau false jika gagal
 */
function openssl_encrypt_custom($data, $method = 'AES-128-CBC', $key = 'panduekawardhana', $options = 0, $iv = null) 
{
    if (empty($data) || !is_string($data)) {
        return false;
    }
    
    if ($iv === null) {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($method));
    }
    
    $encrypted = openssl_encrypt($data, $method, $key, $options, $iv);
    
    if ($encrypted === false) {
        log_message('error', 'Enkripsi OpenSSL gagal');
        return false;
    }
    
    // Return IV + data yang telah dienkripsi, base64 encoded
    return base64_encode($iv . $encrypted);
}

/**
 * Dekripsi data menggunakan OpenSSL
 * 
 * @param string $encrypted_data Data yang telah dienkripsi dan di-encode base64
 * @param string $method Metode enkripsi
 * @param string $key Kunci enkripsi
 * @param int $options Opsi untuk openssl_decrypt
 * @return string|false Data yang telah didekripsi atau false jika gagal
 */
function openssl_decrypt_custom($encrypted_data, $method = 'AES-128-CBC', $key = 'panduekawardhana', $options = 0) 
{
    // Validasi input
    if (empty($encrypted_data) || !is_string($encrypted_data)) {
        return false;
    }
    
    try {
        // Decode base64
        $data = base64_decode($encrypted_data, true);
        
        if ($data === false || strlen($data) < 16) {
            log_message('error', 'Format data yang telah dienkripsi tidak valid');
            return false;
        }
        
        // Ekstrak IV dan data yang telah dienkripsi
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        
        // Dekripsi data
        $decrypted = openssl_decrypt($encrypted, $method, $key, $options, $iv);
        
        if ($decrypted === false) {
            log_message('error', 'Dekripsi OpenSSL gagal');
            return false;
        }
        
        return $decrypted;
        
    } catch (Exception $e) {
        log_message('error', 'Kesalahan dekripsi: ' . $e->getMessage());
        return false;
    }
}