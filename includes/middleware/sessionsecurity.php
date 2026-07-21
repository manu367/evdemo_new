<?php

/**
 * ------------------------------------------------------------
 * Session Security Middleware
 * ------------------------------------------------------------
 *
 * Purpose:
 * Protects user sessions against common attacks.
 *
 * Protection Includes:
 *
 * ✔ Secure Session Cookies
 * ✔ HttpOnly Cookies
 * ✔ SameSite Cookies
 * ✔ Session Timeout
 * ✔ Session Fingerprint Validation
 * ✔ Session Fixation Protection
 *
 * ------------------------------------------------------------
 * Request Flow
 * ------------------------------------------------------------
 *
 * Browser
 *      │
 *      ▼
 * Request
 *      │
 *      ▼
 * SessionSecurityMiddleware
 *      │
 *      ├── Invalid Session
 *      │       │
 *      │       ▼
 *      │   Destroy Session
 *      │
 *      ▼
 * next()
 *      │
 *      ▼
 * Controller
 *
 */

class SessionSecurityMiddleware
{

    /**
     * Session Timeout
     *
     * Default : 30 Minutes
     */
    private int $sessionTimeout = 1800;


    /**
     * --------------------------------------------------------
     * Handle Request
     * --------------------------------------------------------
     *
     * @param callable $next
     * @return mixed
     */
    public function handle(callable $next)
    {

        /**
         * Configure Session Cookie
         */

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ]);



        /**
         * Start Session
         */

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }



        /**
         * --------------------------------------------
         * Session Fingerprint
         * --------------------------------------------
         *
         * Prevent Session Hijacking
         */

        $fingerprint = hash(
            'sha256',
            ($_SERVER['REMOTE_ADDR'] ?? '') .
            ($_SERVER['HTTP_USER_AGENT'] ?? '')
        );

        if (!isset($_SESSION['fingerprint'])) {

            $_SESSION['fingerprint'] = $fingerprint;

        } elseif ($_SESSION['fingerprint'] !== $fingerprint) {

            session_unset();
            session_destroy();

            header("Location: /login.php?error=session");

            exit;
        }



        /**
         * --------------------------------------------
         * Session Timeout
         * --------------------------------------------
         */

        if (isset($_SESSION['last_activity'])) {

            if (
                (time() - $_SESSION['last_activity']) >
                $this->sessionTimeout
            ) {

                session_unset();

                session_destroy();

                header("Location: /login.php?error=timeout");

                exit;
            }
        }

        $_SESSION['last_activity'] = time();



        /**
         * Continue Request
         */

        return $next();
    }



    /**
     * --------------------------------------------------------
     * Regenerate Session ID
     * --------------------------------------------------------
     *
     * Call after:
     *
     * ✔ Login
     * ✔ Password Change
     * ✔ Role Change
     * ✔ Privilege Escalation
     *
     */

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }



    /**
     * --------------------------------------------------------
     * Destroy Session
     * --------------------------------------------------------
     *
     * Used During Logout
     *
     */

    public static function destroy(): void
    {

        session_unset();

        session_destroy();
    }



    /**
     * --------------------------------------------------------
     * Change Session Timeout
     * --------------------------------------------------------
     *
     * Example:
     *
     * $middleware->setTimeout(3600);
     *
     */

    public function setTimeout(int $seconds): void
    {
        $this->sessionTimeout = $seconds;
    }

}

/**
 * if ($loginSuccess) {
 *
 * $_SESSION['userid'] = $user['id'];
 *
 * SessionSecurityMiddleware::regenerate();
 *
 * CSRFProtectionMiddleware::regenerateToken();
 *
 * header("Location: dashboard.php");
 * exit;
 * }
 */