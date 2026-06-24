<?php
// includes/cache.php

class FileCache {
    private $cacheDir;
    private $defaultTtl;

    public function __construct($ttl = 900) {
        $this->cacheDir = CACHE_DIR;
        $this->defaultTtl = $ttl;
    }

    private function getCacheFile($key) {
        return $this->cacheDir . '/' . md5($key) . '.json';
    }

    public function get($key) {
        $file = $this->getCacheFile($key);
        if (!file_exists($file)) {
            return null;
        }

        $content = file_get_contents($file);
        $data = json_decode($content, true);
        if (!$data || !isset($data['expires']) || !isset($data['content'])) {
            return null;
        }

        if (time() > $data['expires']) {
            $this->delete($key);
            return null;
        }

        return $data['content'];
    }

    public function set($key, $value, $ttl = null) {
        $ttl = $ttl !== null ? $ttl : $this->defaultTtl;
        $file = $this->getCacheFile($key);
        $data = [
            'expires' => time() + $ttl,
            'content' => $value
        ];
        
        return file_put_contents($file, json_encode($data)) !== false;
    }

    public function delete($key) {
        $file = $this->getCacheFile($key);
        if (file_exists($file)) {
            return unlink($file);
        }
        return false;
    }

    public function clear() {
        $files = glob($this->cacheDir . '/*.json');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        return true;
    }
}
?>
