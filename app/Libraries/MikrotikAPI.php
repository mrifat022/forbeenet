<?php

namespace App\Libraries;

use RouterOS\Client;
use RouterOS\Query;

/**
 * Mikrotik RouterOS API Client
 * Using evilfreelancer/routeros-api-php library
 */
class MikrotikAPI
{
    private $host;
    private $port;
    private $username;
    private $password;
    private $client;
    private $connected = false;
    private $error;

    public function __construct($host = null, $port = 8728, $username = null, $password = null)
    {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
    }

    /**
     * Connect to Mikrotik
     */
    public function connect()
    {
        try {
            $this->client = new Client([
                'host' => $this->host,
                'user' => $this->username,
                'pass' => $this->password,
                'port' => (int)$this->port,
            ]);

            $this->connected = true;
            return true;
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Test connection
     */
    public function testConnection()
    {
        return $this->connect();
    }

    /**
     * Disconnect from Mikrotik
     */
    public function disconnect()
    {
        $this->connected = false;
        $this->client = null;
    }

    /**
     * Get system identity
     */
    public function getIdentity()
    {
        if (!$this->connected) {
            $this->error = 'Not connected';
            return false;
        }

        try {
            $query = new Query('/system/identity/print');
            $response = $this->client->query($query)->read();
            return $response;
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Get system resource
     */
    public function getResource()
    {
        if (!$this->connected) {
            $this->error = 'Not connected';
            return false;
        }

        try {
            $query = new Query('/system/resource/print');
            $response = $this->client->query($query)->read();
            return $response;
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Get interfaces
     */
    public function getInterfaces()
    {
        if (!$this->connected) {
            $this->error = 'Not connected';
            return false;
        }

        try {
            $query = new Query('/interface/print');
            $response = $this->client->query($query)->read();
            return $response;
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Get error message
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Check if connected
     */
    public function isConnected()
    {
        return $this->connected;
    }

    /**
     * Get RouterOS client instance
     */
    public function getClient()
    {
        return $this->client;
    }
}
