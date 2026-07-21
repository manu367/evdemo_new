<?php
class AuthenticationMiddleware
{
    public function handle()
    {
        if (!isset($_SESSION['userid']) || empty($_SESSION['userid'])) {
            header("Location: /index.php?errormsg=Authentication is failed ".__LINE__);
            exit;
        }
        // Authenticated, request continue hogi
        return true;
    }
}