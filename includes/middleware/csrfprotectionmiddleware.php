<?php
/**
 * ------------------------------------------------------------
 * CSRF Protection Middleware
 * ------------------------------------------------------------
 * Purpose:
 * Protects the application against Cross-Site Request Forgery (CSRF)
 * contains a secret token that only your website knows.
 */

class CSRFProtectionMiddleware
{

    /**
     * --------------------------------------------------------
     * Handle Incoming Request
     * --------------------------------------------------------
     * This method is executed before the controller.
     * If the request passes CSRF validation,
     * execution continues.
     * Otherwise the request is terminated.
     * @param callable $next
     * @return mixed
     */
    public function handle(callable $next){

        /**
         * Current Request Method : GET , POST , PUT , DELETE
         */
        $method = $_SERVER['REQUEST_METHOD'];

        /**
         * GET requests never modify data.
         * Therefore CSRF validation is unnecessary.
         * Only validate methods that modify data.
         */
        $protectedMethods = [ 'POST',  'PUT', 'PATCH',  'DELETE' ];

        if (in_array($method, $protectedMethods,true)) {

            /**
             Token stored inside session.
             Created during page rendering.
             */
            $sessionToken = $_SESSION['csrf_token'] ?? '';

            /**
             Token submitted from HTML Form.
             <input type="hidden" name="_token">
             */

            $requestToken = $_POST['_token'] ?? '';

            /**
            API Requests
             * AJAX usually sends token
             * in request header.
             */

            if (empty($requestToken)) {
                $headers = getallheaders();
                $requestToken = $headers['X-CSRF-TOKEN'] ?? '';
            }
            /**
             * Validate Tokens
             *
             * hash_equals()
             * protects against timing attacks.
             */
            if (
                empty($sessionToken) ||
                empty($requestToken) ||
                !hash_equals($sessionToken, $requestToken)
            ) {
                session_destroy();
                header("Location: /index.php?errormsg=CSRF Token Mismatch".__LINE__);
                exit;
            }
        }

        /**
         * Request is safe.
         *
         * Continue execution.
         */
        return $next();
    }


    /**
     * Generate CSRF Token
     * Example:
     * <input type="hidden" name="_token" value="<?= CSRFProtectionMiddleware::generateToken() ?>">
     * @return string
     */
    public static function generateToken(): string{
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }


    /**
     * --------------------------------------------------------
     * Regenerate Token
     * --------------------------------------------------------
     *
     * Recommended after:
     *
     * • Login
     * • Logout
     * • Password Change
     * • Sensitive Operations
     * This invalidates the previous token.
     * @return void
     */
    public static function regenerateToken(): void
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
/**
 *  Login time
 * if ($loginSuccess) {
 *
 * $_SESSION['userid'] = $user['id'];
 *
 * session_regenerate_id(true);
 *
 * CSRFProtectionMiddleware::regenerateToken();
 *
 * header("Location: dashboard.php");
 * exit;
 * }
 */

/**
 * Logout
 * session_start();
 * session_unset();
 * session_destroy();
 * header("Location: login.php");
 * exit;
 */


/*
 password changes me
  if ($passwordChanged) {
    session_regenerate_id(true);
    CSRFProtectionMiddleware::regenerateToken();
}

Sensitive Operations
session_regenerate_id(true);
CSRFProtectionMiddleware::regenerateToken();
 */