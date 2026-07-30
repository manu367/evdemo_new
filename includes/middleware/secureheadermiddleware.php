<?php

/**
 * ------------------------------------------------------------
 * Secure Headers Middleware
 * ------------------------------------------------------------
 *
 * Purpose:
 * Adds security-related HTTP headers to every response.
 *
 * Why?
 * Modern browsers understand special HTTP headers that improve
 * your application's security without changing application logic.
 *
 * Protection Includes:
 *
 * ✔ Clickjacking
 * ✔ MIME Type Sniffing
 * ✔ Referrer Leakage
 * ✔ Cross-Origin Resource Sharing
 * ✔ XSS (Partial Protection)
 *
 * ------------------------------------------------------------
 * Request Flow
 * ------------------------------------------------------------
 *
 * Browser
 *     │
 *     ▼
 * Request
 *     │
 *     ▼
 * SecureHeadersMiddleware
 *     │
 *     ▼
 * Add Security Headers
 *     │
 *     ▼
 * Controller
 *     │
 *     ▼
 * Response
 *
 */

class SecureHeadersMiddleware
{

    /**
     * --------------------------------------------------------
     * Handle Request
     * --------------------------------------------------------
     *
     * Adds security headers before sending the response.
     *
     * @param callable $next
     * @return mixed
     */
    public function handle(callable $next)
    {

        /**
         * ----------------------------------------------------
         * Prevent MIME Type Sniffing
         * ----------------------------------------------------
         *
         * Browser will trust the Content-Type sent
         * by the server.
         */
        header('X-Content-Type-Options: nosniff');



        /**
         * ----------------------------------------------------
         * Prevent Clickjacking
         * ----------------------------------------------------
         *
         * Prevents your website from loading
         * inside an iframe.
         */
        header('X-Frame-Options: SAMEORIGIN');



        /**
         * ----------------------------------------------------
         * Control Referrer Information
         * ----------------------------------------------------
         *
         * Sends only minimal referrer information.
         */
        header('Referrer-Policy: strict-origin-when-cross-origin');



        /**
         * ----------------------------------------------------
         * Browser Permissions
         * ----------------------------------------------------
         *
         * Disable browser features
         * unless explicitly allowed.
         */
        header(
            'Permissions-Policy: geolocation=(), microphone=(), camera=()'
        );



        /**
         * ----------------------------------------------------
         * Cross Origin Opener Policy
         * ----------------------------------------------------
         */
        header('Cross-Origin-Opener-Policy: same-origin');



        /**
         * ----------------------------------------------------
         * Cross Origin Resource Policy
         * ----------------------------------------------------
         */
        header('Cross-Origin-Resource-Policy: same-origin');



        /**
         * ----------------------------------------------------
         * Cross Origin Embedder Policy
         * ----------------------------------------------------
         */
        header('Cross-Origin-Embedder-Policy: require-corp');



        /**
         * ----------------------------------------------------
         * Remove Powered By Header
         * ----------------------------------------------------
         */
        header_remove('X-Powered-By');



        /**
         * ----------------------------------------------------
         * Strict Transport Security (HTTPS Only)
         * ----------------------------------------------------
         *
         * Enable ONLY if your application
         * always uses HTTPS.
         */
        if (
            isset($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] === 'on'
        ) {

            header(
                'Strict-Transport-Security: max-age=31536000; includeSubDomains; preload'
            );
        }



        /**
         * ----------------------------------------------------
         * Content Security Policy
         * ----------------------------------------------------
         *
         * Restricts loading resources
         * from unknown websites.
         *
         * Modify according to your project.
         */
        header(
            "Content-Security-Policy: default-src 'self'; img-src 'self' data:; script-src 'self'; style-src 'self' 'unsafe-inline'; object-src 'none';"
        );



        /**
         * Continue Request
         */
        return $next();
    }
}