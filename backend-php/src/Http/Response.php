<?php

declare(strict_types=1);

namespace App\Http;

class Response
{
    private const HEADER_CONTENT_TYPE = 'Content-Type';
    private const HEADER_CORS = 'Access-Control-Allow-Origin';
    private const CONTENT_TYPE_JSON = 'application/json; charset=UTF-8';
    private const DEFAULT_CORS_ORIGIN = '*';
    private const DEFAULT_JSON_FLAGS = JSON_UNESCAPED_UNICODE;

    /**
     * Output a JSON response with optional overrides.
     *
     * @param mixed $data
     * @param int $code
     * @param array<string,string> $headers Additional headers to set (overrides defaults).
     * @param int $jsonFlags JSON encoding flags (default keeps unicode unescaped).
     * @param bool $cors Whether to include Access-Control-Allow-Origin header.
     */
    public static function json($data, int $code = 200, array $headers = [], int $jsonFlags = self::DEFAULT_JSON_FLAGS, bool $cors = true): void
    {
        http_response_code($code);

        $baseHeaders = [
            self::HEADER_CONTENT_TYPE => self::CONTENT_TYPE_JSON,
        ];
        if ($cors) {
            $baseHeaders[self::HEADER_CORS] = self::DEFAULT_CORS_ORIGIN;
        }

        $finalHeaders = array_merge($baseHeaders, $headers);
        self::sendHeaders($finalHeaders);

        $json = json_encode($data, $jsonFlags);
        if ($json === false) {
            if ($code < 400) {
                http_response_code(500);
            }
            $errorPayload = [
                'error' => 'JSON encoding failed',
                'message' => json_last_error_msg(),
            ];
            echo json_encode($errorPayload, $jsonFlags) ?: '{"error":"JSON encoding failed"}';
            return;
        }

        echo $json;
    }

    /**
     * Sends headers unless headers have already been sent.
     *
     * @param array<string,string> $headers
     */
    private static function sendHeaders(array $headers): void
    {
        if (headers_sent()) {
            return;
        }
        foreach ($headers as $name => $value) {
            header($name . ': ' . $value);
        }
    }
}
