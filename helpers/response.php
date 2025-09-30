<?php
/**
 * Mengirim response JSON standar
 * @param array $data
 * @param int $status
 * @param string $message
 */
function jsonResponse($data = [], int $status = 200, string $message = "OK")
{
    header("Content-Type: application/json");
    http_response_code($status);
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}
