<?php

namespace App\Support;

use Illuminate\Database\Connectors\MySqlConnector;
use Illuminate\Support\Sleep;
use PDOException;

/**
 * The shared hosting server sometimes refuses a new MySQL connection for a moment when many arrive together
 * ("[2002] Operation not permitted"). Instead of showing the visitor an error page, wait briefly and try again.
 * Only the connection itself is retried, before any query has run, so nothing can be saved twice.
 */
class RetryingMySqlConnector extends MySqlConnector
{
    /** Waits between attempts, in milliseconds: about two seconds in total. */
    private const WAITS = [100, 300, 600, 1000];

    /** Temporary failures: 2002/2003 cannot reach the server, 1040/1203 too many connections. Wrong passwords etc. fail at once. */
    private const TEMPORARY_ERRORS = [2002, 2003, 1040, 1203];

    /** Set once all attempts have failed, so that building the error page does not wait all over again. */
    private bool $serverIsDown = false;

    /**
     * @param  string  $dsn
     * @param  array<string, mixed>  $config
     * @param  array<int, mixed>  $options
     */
    public function createConnection($dsn, array $config, array $options): \PDO
    {
        $waits = $this->serverIsDown ? [] : self::WAITS;

        while (true) {
            try {
                $connection = parent::createConnection($dsn, $config, $options);
                $this->serverIsDown = false;

                return $connection;
            } catch (PDOException $exception) {
                if (! in_array((int) $exception->getCode(), self::TEMPORARY_ERRORS, true)) {
                    throw $exception;
                }
                if ($waits === []) {
                    $this->serverIsDown = true;

                    throw $exception;
                }
                Sleep::for(array_shift($waits))->milliseconds();
            }
        }
    }
}
