<?php
/**
 * Security Headers Configuration
 * Implements security headers to prevent various attacks
 */

class SecurityHeaders {
    
    /**
     * Set all security headers
     */
    public static function setSecurityHeaders() {
        // Prevent clickjacking
        header('X-Frame-Options: DENY');
        
        // Enable XSS Protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // HSTS - Force HTTPS for 1 year
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
        }
        
        // Content Security Policy - Handled by CSPHandler.php
        // $csp = "default-src 'self'; " .
        //        "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://unpkg.com https://cdn.jsdelivr.net; " .
        //        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://use.fontawesome.com https://unpkg.com; " .
        //        "font-src 'self' https://fonts.gstatic.com https://use.fontawesome.com; " .
        //        "img-src 'self' data: https:; " .
        //        "connect-src 'self' https://nominatim.openstreetmap.org; " .
        //        "frame-src 'none'";
        // header("Content-Security-Policy: $csp");
        
        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Feature Policy
        header("Permissions-Policy: geolocation=(), camera=(), microphone=()");
    }
    
    /**
     * Set security headers without CSP (CSP handled separately)
     */
    public static function setSecurityHeadersWithoutCSP() {
        // Prevent clickjacking
        header('X-Frame-Options: DENY');
        
        // Enable XSS Protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // HSTS - Force HTTPS for 1 year (SECURITY FIX: Always enforce in production)
        if (!self::isDevelopmentMode()) {
            // Production: Always enforce HSTS
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
        } else if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            // Development: Only if already on HTTPS
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
        }
        
        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Feature Policy
        header("Permissions-Policy: geolocation=(), camera=(), microphone=()");
    }
    
    /**
     * Set secure session configuration
     */
    public static function setSecureSession() {
        // Force HTTPS for production security
        if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
            // Allow localhost and development environments
            $isLocalhost = (
                $_SERVER['HTTP_HOST'] === 'localhost' || 
                strpos($_SERVER['HTTP_HOST'], '127.0.0.1') === 0 ||
                strpos($_SERVER['HTTP_HOST'], '::1') === 0
            );
            
            if (!$isLocalhost && !self::isDevelopmentMode()) {
                $redirectURL = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                header("Location: $redirectURL", true, 301);
                exit();
            }
        }
        
        // Set secure session parameters
        if (session_status() === PHP_SESSION_NONE) {
            // CRITICAL FIX: Use PHP 7.2 compatible syntax
            if (PHP_VERSION_ID >= 70300) {
                // PHP 7.3+ supports array format
                session_set_cookie_params([
                    'lifetime' => 3600, // 1 hour
                    'path' => '/',
                    'domain' => '',
                    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]);
            } else {
                // PHP 7.2 and below - use old format
                session_set_cookie_params(
                    3600,  // lifetime
                    '/',   // path
                    '',    // domain
                    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on', // secure
                    true   // httponly
                );
            }
            session_start();
            
            // Regenerate session ID periodically
            if (!isset($_SESSION['created'])) {
                $_SESSION['created'] = time();
            } else if (time() - $_SESSION['created'] > 1800) { // 30 minutes
                session_regenerate_id(true);
                $_SESSION['created'] = time();
            }
        }
    }
    
    /**
     * Check if application is in development mode
     */
    private static function isDevelopmentMode() {
        // Check common development indicators
        if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'localhost') {
            return true;
        }
        if (isset($_SERVER['HTTP_HOST']) && (
            strpos($_SERVER['HTTP_HOST'], 'localhost') !== false ||
            strpos($_SERVER['HTTP_HOST'], '.local') !== false
        )) {
            return true;
        }
        if (isset($_SERVER['DOCUMENT_ROOT']) && strpos($_SERVER['DOCUMENT_ROOT'], 'xampp') !== false) {
            return true;
        }
        
        return false;
    }
}