<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\RetryingMySqlConnector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Sleep;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DatabaseLoadTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_site_uses_the_retrying_connector(): void
    {
        $this->assertInstanceOf(RetryingMySqlConnector::class, app('db.connector.mysql'));
    }

    public function test_a_briefly_refused_connection_is_retried(): void
    {
        Sleep::fake();
        $connector = $this->connectorFailing(times: 3, code: 2002);

        $this->assertInstanceOf(PDO::class, $connector->createConnection('', [], []));
        $this->assertSame(4, $connector->attempts);
        Sleep::assertSleptTimes(3);
    }

    public function test_it_gives_up_after_the_last_wait_and_then_fails_at_once(): void
    {
        Sleep::fake();
        $connector = $this->connectorFailing(times: 100, code: 2002);

        foreach ([5, 6] as $attemptsSoFar) {
            try {
                $connector->createConnection('', [], []);
                $this->fail('The connection should not succeed.');
            } catch (PDOException) {
                $this->assertSame($attemptsSoFar, $connector->attempts);
            }
        }
        Sleep::assertSleptTimes(4);
    }

    public function test_a_wrong_password_is_not_retried(): void
    {
        Sleep::fake();
        $connector = $this->connectorFailing(times: 100, code: 1045);

        $this->assertThrows(fn () => $connector->createConnection('', [], []), PDOException::class);
        $this->assertSame(1, $connector->attempts);
        Sleep::assertNeverSlept();
    }

    #[DataProvider('publicPages')]
    public function test_a_page_reads_the_saved_text_and_settings_once(string $path): void
    {
        config(['cache.default' => 'database']);
        $this->get($path)->assertOk();
        app()->forgetScopedInstances();

        DB::enableQueryLog();
        $this->get($path)->assertOk();

        $cacheReads = collect(DB::getQueryLog())->filter(fn (array $query): bool => str_contains($query['query'], '`cache`'));
        $this->assertLessThanOrEqual(5, $cacheReads->count());
    }

    /** @return array<string, array{string}> */
    public static function publicPages(): array
    {
        return ['home' => ['/'], 'about' => ['/about']];
    }

    public function test_a_changed_setting_shows_at_once(): void
    {
        $setting = Setting::create(['key' => 'load_test', 'group' => 'test', 'label' => 'Test', 'type' => 'text', 'value' => 'before']);
        $this->assertSame('before', setting('load_test'));

        $setting->update(['value' => 'after']);

        $this->assertSame('after', setting('load_test'));
    }

    private function connectorFailing(int $times, int $code): RetryingMySqlConnector
    {
        return new class($times, $code) extends RetryingMySqlConnector
        {
            public int $attempts = 0;

            public function __construct(private int $failures, private int $errorCode) {}

            protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options): PDO
            {
                $this->attempts++;
                if ($this->attempts <= $this->failures) {
                    throw new PDOException("SQLSTATE[HY000] [{$this->errorCode}] Operation not permitted", $this->errorCode);
                }

                return new PDO('sqlite::memory:');
            }
        };
    }
}
