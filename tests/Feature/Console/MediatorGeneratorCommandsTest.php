<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Console;

use DifferentUniverse\CqbusMediator\Tests\TestCase;

final class MediatorGeneratorCommandsTest extends TestCase
{
    private string $appRoot;

    private string $appPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->appRoot = \sys_get_temp_dir() . '/cqbus-mediator-generator-tests-' . \bin2hex(\random_bytes(8));
        $this->appPath = $this->appRoot . '/app';
        \mkdir($this->appPath, 0777, true);
        \file_put_contents($this->appRoot . '/composer.json', '{"autoload":{"psr-4":{"App\\\\":"app/"}}}');

        $this->app->setBasePath($this->appRoot);
        $this->app->useAppPath($this->appPath);
        $this->app['config']->set('mediator.root_namespace', 'Domain\\Mediator');
        $this->app['config']->set('mediator.handler_suffix', 'Handler');
    }

    protected function tearDown(): void
    {
        $this->deleteDirectory($this->appRoot);

        parent::tearDown();
    }

    public function test_make_command_handler_creates_handler_with_configured_namespace_suffix_and_input_channel(): void
    {
        $this->artisan('make:mediator:command-handler', [
            'name' => 'Orders/CreateOrder',
        ])->assertSuccessful();

        $path = $this->appPath . '/Domain/Mediator/Orders/CreateOrderHandler.php';

        self::assertFileExists($path);
        self::assertStringContainsString('namespace App\\Domain\\Mediator\\Orders;', \file_get_contents($path));
        self::assertStringContainsString("#[CommandHandler('CreateOrderHandler')]", \file_get_contents($path));
        self::assertStringContainsString('class CreateOrderHandler', \file_get_contents($path));
    }

    public function test_make_query_handler_does_not_duplicate_configured_suffix(): void
    {
        $this->artisan('make:mediator:query-handler', [
            'name' => 'Orders/LookupOrderHandler',
        ])->assertSuccessful();

        $path = $this->appPath . '/Domain/Mediator/Orders/LookupOrderHandler.php';

        self::assertFileExists($path);
        self::assertStringContainsString('namespace App\\Domain\\Mediator\\Orders;', \file_get_contents($path));
        self::assertStringContainsString("#[QueryHandler('LookupOrderHandler')]", \file_get_contents($path));
        self::assertStringContainsString('class LookupOrderHandler', \file_get_contents($path));
    }

    public function test_make_internal_handler_creates_handler_with_internal_handler_attribute(): void
    {
        $this->app['config']->set('mediator.root_namespace', 'App\\Mediator');

        $this->artisan('make:mediator:internal-handler', [
            'name' => 'Audit/PublishAudit',
        ])->assertSuccessful();

        $path = $this->appPath . '/Mediator/Audit/PublishAuditHandler.php';

        self::assertFileExists($path);
        self::assertStringContainsString('namespace App\\Mediator\\Audit;', \file_get_contents($path));
        self::assertStringContainsString("#[InternalHandler('PublishAuditHandler')]", \file_get_contents($path));
        self::assertStringContainsString('class PublishAuditHandler', \file_get_contents($path));
    }

    public function test_make_command_handler_prefers_project_stub_when_it_exists(): void
    {
        \mkdir($this->appRoot . '/stubs', 0777, true);
        \file_put_contents(
            $this->appRoot . '/stubs/mediator.command-handler.stub',
            <<<'PHP'
<?php

namespace {{ namespace }};

class {{ class }}
{
    public string $source = '{{ input_channel }}:custom';
}
PHP,
        );

        $this->artisan('make:mediator:command-handler', [
            'name' => 'Orders/ArchiveOrder',
        ])->assertSuccessful();

        $path = $this->appPath . '/Domain/Mediator/Orders/ArchiveOrderHandler.php';

        self::assertFileExists($path);
        self::assertStringContainsString("public string \$source = 'ArchiveOrderHandler:custom';", \file_get_contents($path));
    }


    private function deleteDirectory(string $path): void
    {
        if (!\is_dir($path)) {
            return;
        }

        $items = \scandir($path);

        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $itemPath = $path . '/' . $item;

            if (\is_dir($itemPath)) {
                $this->deleteDirectory($itemPath);

                continue;
            }

            \unlink($itemPath);
        }

        \rmdir($path);
    }
}
