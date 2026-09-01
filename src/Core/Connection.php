<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

/**
 * Входные свойства подключения к Серверу ККМ 
 * Можно менять между запросами, пока живёт объект.
 */
trait Connection
{
    /** Хост сервера ККМ (IP или DNS). */
    public string $host = 'localhost';

    /** TCP-порт сервера ККМ. */
    public int $port = 4398;

    /** HTTPS вместо HTTP. */
    public bool $useHttps = false;

    /** Таймаут запроса, секунд. По умолчанию 60. */
    public int $timeout = 60;

    /** Токен авторизации (заголовок api_key). */
    public string $token = '';

    /** Идентификатор терминала (заголовок TerminalId). */
    public string $terminalId = '';

    /** Имя устройства (ККТ). */
    public string $deviceName = '';

    /** Логин для Basic Auth при получении токена. По умолчанию Admin. */
    public string $authUserName = 'Admin';

    /** Пароль для Basic Auth при получении токена. По умолчанию Admin. */
    public string $authPassword = 'Admin';

    /** Имя пула устройств. */
    public string $poolName = '';

    /** Идентификатор документа (для запросов по id/docId). */
    public string $documentId = '';

    /** Номер ФН для печати копии чека по данным ФН. */
    public string $fnNumber = '';

    /** Идентификатор пользователя сервера ККМ. */
    public string $userId = '';
}
