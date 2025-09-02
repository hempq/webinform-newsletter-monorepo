<?php

declare(strict_types=1);

namespace App\Http;

final class Request
{
    /** @return non-empty-string */
    public function getMethod(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    public function getPath(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $qPos = strpos($uri, '?');
        return $qPos === false ? $uri : substr($uri, 0, (int)$qPos);
    }

    public function getContentType(): string
    {
        return $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
    }

    public function getBodyParams(): array
    {
        $contentType = $this->getContentType();

        if (stripos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input') ?: '';
            if ($raw !== '') {
                $data = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                    return $data;
                }
            }
            return [];
        }

        if (!empty($_POST)) {
            return $_POST;
        }

        $raw = file_get_contents('php://input') ?: '';
        if ($raw !== '') {
            $parsed = [];
            parse_str($raw, $parsed);
            if (is_array($parsed)) {
                return $parsed;
            }
        }

        return [];
    }
}

