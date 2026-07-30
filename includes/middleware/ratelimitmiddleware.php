<?php

class RateLimitMiddleware
{
    /*
     * Max requests : abi hame Aacha Server use kar rha hai to 10k request permit kar rha hu and i  future
     *  server configuration kam hoga to request bhi kam kar denege
     */
    private int $maxRequests = 10000;

    /*
     *  me yha 1 Min/ Request handle kr rha hu (matlab 1 min me kitne request aa sakte hai )
     *  ishe handler karne hai DDOS attack and DOS Attack hone par server down nhi jayega. (60%) tak nhi jaayega bas
     *  40% ke liye alg configuration chahiye
     */
    private int $window = 60;         // Time window (seconds)

    public function handle(callable $next){
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        // ye ek cryptography ka hashing function hai to hackable hai but rare condition me
        // ye function kabhi fast hai , and plaintext to hashmemeory store karega
        $key = "rate_limit_" . md5($ip);
        $data = apcu_fetch($key);
        if (!$data) {
            $data = [
                'count' => 1,
                'time'  => time()
            ];
            apcu_store($key, $data, $this->window);
            return $next();
        }
        // Reset after window expires
        if ((time() - $data['time']) > $this->window) {
            $data = ['count' => 1, 'time'  => time()];
            apcu_store($key, $data, $this->window);
            return $next();
        }
        // Increment request count
        $data['count']++;
        apcu_store($key, $data, $this->window);
        if ($data['count'] <= $this->maxRequests) {
            return $next();
        }
        // Rate limit exceeded
        http_response_code(429);
        session_destroy();
        header("Location: /index.php?errormsg=Too Many Request ".__LINE__);
        exit;
    }
}

/*

$middleware = new RateLimitMiddleware();

$middleware->handle(function () {

    // next()
    echo json_encode([
        "success" => true,
        "message" => "Request Allowed"
    ]);

});
 */