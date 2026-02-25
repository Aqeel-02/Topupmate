<?php

     class SimHost {
         
         
    private $licenseServerUrl = 'https://license.totalcommunication.com.ng/validate.php';
    private $validationCacheFile = '/tmp/license_cache.tmp'; // adjust path for Windows/Hosting
    private $cacheDurationSeconds = 86400; // 24 hours cache

    /**
     * Public function you can call anywhere before sensitive operations
     */
    public function Sim() {
        if (!$this->isLicenseLocallyCachedValid()) {
            if (!$this->performOnlineLicenseValidation()) {
                $this->sendLicenseErrorResponse("Service Unavailable. Please contact support if the issue persists. (Code: LC-001)");
                exit();
            }
        }
    }

    /**
     * Validate license from local cache file
     */
    private function isLicenseLocallyCachedValid() {
        if (!file_exists($this->validationCacheFile)) {
            return false;
        }

        $cacheContent = file_get_contents($this->validationCacheFile);
        $cacheData = json_decode($cacheContent, true);

        if (empty($cacheData) || !isset($cacheData['expires']) || !isset($cacheData['status'])) {
            error_log(date('Y-m-d H:i:s') . ' [License Cache Error] Corrupt cache file: ' . $this->validationCacheFile);
            @unlink($this->validationCacheFile);
            return false;
        }

        if (time() > $cacheData['expires']) {
            return false;
        }

        return $cacheData['status'] === 'valid';
    }

    /**
     * Perform online validation against license server
     */
    private function performOnlineLicenseValidation() {
        $domain = $_SERVER["SERVER_NAME"] ?? 'localhost';
        $postData = json_encode(['domain' => $domain]);

        $ch = curl_init($this->licenseServerUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData)
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            error_log(date('Y-m-d H:i:s') . ' [License Validation Error] License server unreachable or cURL error for ' . $domain . ': ' . $curlError);
            return false;
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 200 && isset($responseData['status']) && $responseData['status'] === 'valid') {
            $cacheData = [
                'status' => 'valid',
                'expires' => time() + $this->cacheDurationSeconds
            ];
            file_put_contents($this->validationCacheFile, json_encode($cacheData));
            return true;
        } else {
            $errorMessage = $responseData['message'] ?? 'Unknown license validation error from server.';
            error_log(date('Y-m-d H:i:s') . ' [License Validation Failure] Domain: ' . $domain . ' - Message: ' . $errorMessage);

            @unlink($this->validationCacheFile);
            return false;
        }
    }

    /**
     * Send error response and exit
     */
    private function sendLicenseErrorResponse($message) {
        header('HTTP/1.0 403 Forbidden');
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => $message
        ]);
        exit();
    }
}
