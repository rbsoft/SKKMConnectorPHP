<?php

declare(strict_types=1);

namespace RBSoftSkkm\Internal;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\RequestOptions;
use stdClass;
use Throwable;

/**
 * HTTP-вызов Сервера ККМ. Порт SkkmConnector.Transport.cs 1.34.42.
 *
 * @internal
 */
trait ConnectorHttp
{
    private const API_PATH = '/PrintService/api/v4/';
    private const DEFAULT_PORT = 4398;
    private const REQUEST_TIMEOUT = 60;
    /** CURLE_OPERATION_TIMEDOUT: константа есть только при расширении curl. */
    private const CURL_TIMEOUT = 28;

    private function DeviceQuery(): string
    {
        return 'device='.rawurlencode($this->DeviceName);
    }

    private function IdQuery(): string
    {
        return 'id='.rawurlencode($this->DocId);
    }

    private function PostTask(string $path, stdClass $body): bool
    {
        return $this->Call('POST', $path, $body, function (mixed $r): void {
            if ($this->ok && JsonRead::Text($r) !== '') {
                $this->DocId = JsonRead::Text($r);
            }
        });
    }

    private function GetDocument(string $path, ?callable $read = null): bool
    {
        return $this->Call('GET', $path.'?'.$this->IdQuery(), null, $read ?? $this->ReadDocument(...));
    }

    /**
     * GET списка. device всегда; from, to, shift и isProcessed — только если заданы.
     *
     * @param ?callable(mixed): void $read свой разбор Result вместо развёрнутого JSON
     */
    private function GetReportList(string $path, ?callable $read = null): bool
    {
        $query = 'device='.rawurlencode($this->DeviceName);
        if ($this->FromDate !== null) {
            $query .= '&from='.$this->FromDate->format('Y-m-d');
        }
        if ($this->ToDate !== null) {
            $query .= '&to='.$this->ToDate->format('Y-m-d');
        }
        if ($this->ShiftNumber > 0) {
            $query .= '&shift='.$this->ShiftNumber;
        }
        if ($this->IsProcessed !== null) {
            $query .= '&isProcessed='.($this->IsProcessed ? 'true' : 'false');
        }

        return $this->Call('GET', $path.'?'.$query, null, $read);
    }

    private function Call(string $method, string $path, ?stdClass $body = null, ?callable $read = null): bool
    {
        [$ok, $code, $description, $result] = $this->Send($method, $path, $body);
        $this->ResetResponse();
        $this->ok = $ok;
        $this->ErrorCode = $code;
        $this->ErrorDescription = $description;
        if ($result !== null && $read !== null) {
            $read($result);
        }
        if (!$this->reportValuesReady) {
            $this->ReportValues = self::ToReportValues($result);
        }
        $this->docIdFromResponse = true;

        return $this->ok;
    }

    /**
     * @return array{bool,int,string,mixed}
     */
    private function Send(string $method, string $path, ?stdClass $body): array
    {
        if ($this->disposed) {
            return [false, -1, 'Коннектор закрыт. Создайте новый SkkmConnector.', null];
        }
        $this->cancelRequested = false;
        [$host, $port] = self::ParseAddress($this->Address);
        // Код 1 из колбэка curl обрывает передачу сразу (CURLE_ABORTED_BY_CALLBACK).
        // Исключение из progress Guzzle до конца ожидания передачу не останавливает.
        $stop = function (mixed ...$ignored): int {
            unset($ignored);
            if ($this->cancelRequested || ($this->cancelProbe !== null && ($this->cancelProbe)())) {
                $this->cancelRequested = true;

                return 1;
            }

            return 0;
        };
        $options = [
            RequestOptions::HTTP_ERRORS => false,
            RequestOptions::TIMEOUT => self::REQUEST_TIMEOUT,
            RequestOptions::HEADERS => [
                'api_key' => $this->Token,
                'terminalId' => $this->TerminalId,
            ],
        ];
        if (defined('CURLOPT_PROGRESSFUNCTION') && defined('CURLOPT_NOPROGRESS')) {
            $options[RequestOptions::CURL] = [
                CURLOPT_NOPROGRESS => false,
                CURLOPT_PROGRESSFUNCTION => $stop,
            ];
        } else {
            $options[RequestOptions::PROGRESS] = function () use ($stop): void {
                if ($stop() === 1) {
                    throw new \RuntimeException('Запрос отменён');
                }
            };
        }
        if ($body !== null) {
            $options[RequestOptions::BODY] = (string) json_encode(
                $body,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT,
            );
            $options[RequestOptions::HEADERS]['Content-Type'] = 'application/json; charset=utf-8';
        }

        try {
            $response = $this->Client()->request($method, "http://{$host}:{$port}".self::API_PATH.$path, $options);
        } catch (Throwable $e) {
            return $this->SendError($e);
        }

        $status = $response->getStatusCode();
        $text = (string) $response->getBody();
        if ($status !== 200) {
            return [false, $status, self::ErrorText($text) ?? self::HttpStatusError($host, $port, $status), null];
        }
        if (trim($text) === '') {
            return [false, 0, '', null];
        }
        $root = json_decode($text);
        if (!$root instanceof stdClass) {
            return [false, $status, self::HttpStatusError($host, $port, $status).' Некорректный ответ сервера.', null];
        }
        return [
            JsonRead::Bool($root, 'Success'),
            JsonRead::Int($root, 'Code'),
            JsonRead::Str($root, 'Description'),
            JsonRead::Get($root, 'Result'),
        ];
    }

    /** @return array{bool,int,string,null} */
    private function SendError(Throwable $e): array
    {
        if ($this->cancelRequested) {
            return [false, -3, 'Запрос отменён', null];
        }
        $curlTimeout = ($e instanceof ConnectException || $e instanceof RequestException)
            && ($e->getHandlerContext()['errno'] ?? null) === self::CURL_TIMEOUT;
        if ($curlTimeout || stripos($e->getMessage(), 'timed out') !== false) {
            return [false, -2, 'Превышено время ожидания ответа сервера', null];
        }

        return [false, -1, 'Ошибка соединения: '.$e->getMessage(), null];
    }

    private static function ErrorText(string $body): ?string
    {
        if (trim($body) === '') {
            return null;
        }
        $trimmed = ltrim($body, "\u{FEFF} \t\r\n");
        if (str_starts_with($trimmed, '{')) {
            try {
                $root = json_decode($trimmed, false, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                return null;
            }
            if (!$root instanceof stdClass) {
                return null;
            }
            $description = JsonRead::Str($root, 'Description');

            return $description !== '' ? $description : null;
        }
        $from = stripos($body, '<p>');
        if ($from === false) {
            return null;
        }
        $from += 3;
        $to = stripos($body, '</p>', $from);
        if ($to === false) {
            return null;
        }
        $text = html_entity_decode(substr($body, $from, $to - $from));
        $quote = strpos($text, '"');
        $end = $quote === false ? false : strpos($text, '"', $quote + 1);
        $text = trim($end === false ? $text : substr($text, $quote + 1, $end - $quote - 1));

        return $text !== '' ? $text : null;
    }

    private static function HttpStatusError(string $host, int $port, int $status): string
    {
        $text = "{$host}:{$port} Код ошибки: {$status}.";
        if ($status === 401) {
            $text .= ' Авторизация не пройдена.';
        } elseif ($status === 404) {
            $text .= ' Ресурс не найден на сервере.';
        } elseif ($status === 500) {
            $text .= ' Сбой на сервере.';
        }

        return $text;
    }

    /** @return array{string,int} */
    private static function ParseAddress(string $address): array
    {
        $address = trim($address);
        if ($address === '') {
            return ['localhost', self::DEFAULT_PORT];
        }
        $colon = strrpos($address, ':');
        if ($colon !== false) {
            $port = substr($address, $colon + 1);
            if (ctype_digit($port) && (int) $port >= 1 && (int) $port <= 65535) {
                $host = substr($address, 0, $colon);

                return [$host !== '' ? $host : 'localhost', (int) $port];
            }
        }

        return [$address, self::DEFAULT_PORT];
    }

    private static function NewGuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }

    private function Client(): Client
    {
        return $this->http ??= new Client([RequestOptions::CONNECT_TIMEOUT => 10]);
    }
}
