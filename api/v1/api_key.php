<?php
require_once 'config.php';
require_once 'db_connect.php';
require_once 'response.php';

class ApiKeyValidator {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }
    
    /**
     * Validate API key from request headers
     */
    public function validate() {
        $headers = getallheaders();
        $api_key = null;
        
        if (isset($headers['Authorization'])) {
            $auth = $headers['Authorization'];
            if (strpos($auth, 'Bearer ') === 0) {
                $api_key = substr($auth, 7);
            } else {
                $api_key = $auth;
            }
        } 
        // Also check for X-API-Key header (alternative method)
        else if (isset($headers['X-API-Key'])) {
            $api_key = $headers['X-API-Key'];
        }
        
        // No API key provided
        if (empty($api_key)) {
            Response::unauthorized('API key is required');
        }
        
        // Validate API key in database
        $api_key = $this->conn->real_escape_string($api_key);
        $sql = "SELECT * FROM api_keys WHERE api_key = '$api_key' AND is_active = 1";
        $result = $this->conn->query($sql);
        
        if ($result->num_rows === 0) {
            Response::unauthorized('Invalid or inactive API key');
        }
        
        $key_data = $result->fetch_assoc();
        
        // Check if key is expired
        if ($key_data['expires_at'] !== null) {
            $expires_at = strtotime($key_data['expires_at']);
            if ($expires_at < time()) {
                Response::unauthorized('API key has expired');
            }
        }
        
        // Update last_used timestamp
        $update_sql = "UPDATE api_keys SET last_used = NOW() WHERE id = " . $key_data['id'];
        $this->conn->query($update_sql);
        
        return $key_data; // Return key data if needed
    }
    
    /**
     * Generate a new secure API key
     */
    public static function generateKey() {
        return bin2hex(random_bytes(32)); // 64 character key
    }
}