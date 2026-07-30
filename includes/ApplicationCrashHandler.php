<?php
class ApplicationCrashHandler{
    private $db;

    public function __construct($db){
        $this->db = $db;
        set_exception_handler([$this,'handleException']);
        set_error_handler([$this,'handleError']);
        register_shutdown_function([$this,'handleShutdown']);
    }

    public function handleException(Throwable $e): void
    {
        $this->saveLog(get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString());
        http_response_code(500);
        exit("Something went wrong.");
    }

    public function handleError($errno, $errstr, $errfile, $errline): bool
    {
        $this->saveLog("PHP Error ($errno)", $errstr, $errfile, $errline, "");
        return false; // PHP ko bhi error handle karne do
    }

    public function handleShutdown(): void
    {
        $error = error_get_last();

        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            $this->saveLog("Fatal Error", $error['message'], $error['file'], $error['line'], "");
        }
    }

    private function saveLog(string $type, string $message, string $file, int $line, string $trace): void {
        $type = $this->db->real_escape_string($type);
        $message = $this->db->real_escape_string($message);
        $file = $this->db->real_escape_string($file);
        $trace = $this->db->real_escape_string($trace);
        $url = $this->db->real_escape_string($_SERVER['REQUEST_URI'] ?? '');
        $method = $this->db->real_escape_string($_SERVER['REQUEST_METHOD'] ?? '');
        $ip = $this->db->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '');
        $agent = $this->db->real_escape_string($_SERVER['HTTP_USER_AGENT'] ?? '');
        $request = $this->db->real_escape_string(json_encode($_REQUEST));

        $userId = $_SESSION['userid'] ?? null;
        $sessionId = session_id();

        $sql = "
            INSERT INTO application_crash_log
            (
                error_type,
                error_message,
                file_name,
                line_number,
                stack_trace,
                request_url,
                request_method,
                user_id,
                session_id,
                ip_address,
                user_agent,
                request_data
            )
            VALUES
            (
                '$type',
                '$message',
                '$file',
                '$line',
                '$trace',
                '$url',
                '$method',
                ".($userId ? "'".$this->db->real_escape_string($userId)."'" : "NULL").",
                '".$this->db->real_escape_string($sessionId)."',
                '$ip',
                '$agent',
                '$request'
            )
        ";

        mysqli_query($this->db,$sql);
    }
}