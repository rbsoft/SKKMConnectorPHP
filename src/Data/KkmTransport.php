<?php

declare(strict_types=1);

namespace Skkm\Connector\Data;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;
use Skkm\Connector\Dto\DtoInterface;

/**
 * HTTP-транспорт к Серверу ККМ.
 *
 * Скрывает REST: методы get/post/put/delete возвращают ResponseResult,
 * авторизация (api_key / Basic), таймаут и разбор конверта — внутри.
 */
final class KkmTransport
{
    private const API_PATH = '/PrintService/api/v4';
    private const DEFAULT_TIMEOUT = 60;

    public string $host = 'localhost';
    public int $port = 4398;
    public bool $useHttps = false;
    public ?string $token = null;
    public ?string $terminalId = null;
    public ?string $basicAuthUser = null;
    public ?string $basicAuthPassword = null;
    public int $timeout = self::DEFAULT_TIMEOUT;

    private ?Client $http = null;

    public function get(string $path, bool $useBasicAuth = false): ResponseResult
    {
        return $this->send('GET', $path, null, $useBasicAuth);
    }

    public function post(string $path, mixed $body = null): ResponseResult
    {
        return $this->send('POST', $path, $body);
    }

    public function put(string $path, mixed $body = null): ResponseResult
    {
        return $this->send('PUT', $path, $body);
    }

    public function delete(string $path): ResponseResult
    {
        return $this->send('DELETE', $path, null);
    }

    private function send(string $method, string $relativeUrl, mixed $body, bool $useBasicAuth = false): ResponseResult
    {
        if ($this->host === '' || $this->port < 1 || $this->port > 65535) {
            return ResponseResult::fail(-1, 'Укажите Host и Port сервера ККМ.');
        }

        $options = [
            RequestOptions::HTTP_ERRORS => false,
            RequestOptions::TIMEOUT => $this->timeout > 0 ? $this->timeout : self::DEFAULT_TIMEOUT,
            RequestOptions::HEADERS => $this->buildHeaders($useBasicAuth),
        ];

        if ($useBasicAuth) {
            $options[RequestOptions::AUTH] = [$this->basicAuthUser ?? '', $this->basicAuthPassword ?? ''];
        }

        if ($body !== null && $method !== 'GET' && $method !== 'DELETE') {
            $options[RequestOptions::BODY] = $this->serializeBody($body);
            $options[RequestOptions::HEADERS]['Content-Type'] = 'application/json';
        }

        try {
            $response = $this->client()->request($method, $this->requestUri($relativeUrl), $options);
        } catch (ConnectException $e) {
            $message = str_contains(strtolower($e->getMessage()), 'timed out')
                ? 'Превышено время ожидания ответа сервера'
                : 'Ошибка соединения: ' . $e->getMessage();
            $code = str_contains(strtolower($e->getMessage()), 'timed out') ? -2 : -1;

            return ResponseResult::fail($code, $message);
        } catch (GuzzleException $e) {
            return ResponseResult::fail(-1, 'Ошибка соединения: ' . $e->getMessage());
        } catch (\InvalidArgumentException $e) {
            // Некорректный URL (например, неверный host) — не роняем клиент.
            return ResponseResult::fail(-1, 'Некорректный адрес сервера ККМ: ' . $e->getMessage());
        }

        $statusCode = $response->getStatusCode();
        $responseBody = (string) $response->getBody();

        if (trim($responseBody) === '') {
            return ResponseResult::fail($statusCode, $this->describeHttpError($statusCode, (string) $response->getReasonPhrase()));
        }

        $parsed = json_decode($responseBody, true);
        if (is_array($parsed)) {
            return ResponseResult::fromArray($parsed);
        }

        return ResponseResult::fail($statusCode, $this->describeHttpError($statusCode, 'некорректный ответ сервера'));
    }

    /**
     * Сериализация тела запроса: DTO в массив, вырезание null, кириллица и слэши без экранирования, отступы.
     */
    private function serializeBody(mixed $body): string
    {
        $data = $this->normalize($body);
        $data = is_array($data) ? self::pruneNulls($data) : $data;

        return (string) json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
        );
    }

    private function normalize(mixed $value): mixed
    {
        if ($value instanceof DtoInterface) {
            return self::pruneNulls(array_map([$this, 'normalize'], $value->toArray()));
        }
        if (is_array($value)) {
            return array_map([$this, 'normalize'], $value);
        }

        return $value;
    }

    /**
     * Рекурсивно удаляет null-элементы (значения, не сериализуемые сервером).
     *
     * @param array<mixed> $data
     * @return array<mixed>
     */
    public static function pruneNulls(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            if ($value === null) {
                continue;
            }
            $result[$key] = is_array($value) ? self::pruneNulls($value) : $value;
        }

        return $result;
    }

    /** @return array<string,string> */
    private function buildHeaders(bool $useBasicAuth): array
    {
        $headers = [];
        if (!$useBasicAuth) {
            if (($this->token ?? '') !== '') {
                $headers['api_key'] = (string) $this->token;
            }
            if (($this->terminalId ?? '') !== '') {
                $headers['TerminalId'] = (string) $this->terminalId;
            }
        }

        return $headers;
    }

    private function requestUri(string $relativeUrl): string
    {
        $scheme = $this->useHttps ? 'https' : 'http';
        $path = self::API_PATH . '/' . ltrim($relativeUrl, '/');

        // IPv6-литерал (например ::1) в URL должен быть в квадратных скобках.
        $host = $this->host;
        if (str_contains($host, ':') && !str_starts_with($host, '[')) {
            $host = '[' . $host . ']';
        }

        return sprintf('%s://%s:%d%s', $scheme, $host, $this->port, $path);
    }

    private function describeHttpError(int $statusCode, string $fallback): string
    {
        return match ($statusCode) {
            401 => 'Ошибка авторизации. Укажите токен или включите анонимный доступ на сервере ККМ.',
            403 => 'Доступ запрещён. Проверьте токен API.',
            default => "Ошибка HTTP {$statusCode}: {$fallback}",
        };
    }

    private function client(): Client
    {
        return $this->http ??= new Client([
            RequestOptions::CONNECT_TIMEOUT => 10,
        ]);
    }
}
