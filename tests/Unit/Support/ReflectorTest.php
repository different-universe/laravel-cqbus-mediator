<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Unit\Support;

use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutAllGlobalPipelines;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutGlobalPipeline;
use DifferentUniverse\CqbusMediator\Enums\HandlerType;
use DifferentUniverse\CqbusMediator\Exceptions\InvalidHandlerException;
use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Support\Reflector;
use DifferentUniverse\CqbusMediator\Tests\Concerns\AssertsExceptionMessages;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\ExplicitInputChannel\ExplicitCommandHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\ExplicitInputChannel\ExplicitQueryHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\ExplicitInputChannel\GenericPayload;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\InternalHandler\PublishAuditTrail;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\InternalHandler\StoreAuditTrail;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\TypedChannel\CreateUser;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\TypedChannel\CreateUserHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\UnionChannel\CreatePost;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\UnionChannel\PublishPost;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\UnionChannel\UpsertContentHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines\AppendAuditPipeline;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines\AppendMetadataPipeline;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines\GlobalPipelineHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines\RemoveCommandPipeline;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines\WithoutAllGlobalsHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines\WithoutOneGlobalHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation\NonInstantiableHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation\PrivateHandleHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation\StaticHandleHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation\ValidConcreteHandler;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation\WithoutHandleHandler;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ReflectorTest extends TestCase
{
    use AssertsExceptionMessages;

    protected function setUp(): void
    {
        parent::setUp();

        $container = new Container();
        $container->instance('app', $container);
        $container->instance('config', new Repository([
            'mediator' => [
                'global_pipelines' => [],
                'command_pipelines' => [],
                'query_pipelines' => [],
            ],
        ]));

        Container::setInstance($container);
        Facade::setFacadeApplication($container);
    }

    protected function tearDown(): void
    {
        MediatorConfig::flushCachedPipelines();
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);

        parent::tearDown();
    }

    public function test_discover_mediator_classes_returns_expected_maps_for_valid_handlers(): void
    {
        // Covers the full discovery happy path: channel_handler_map, handlers, and internal_handlers.
        $data = Reflector::discoverMediatorClasses([
            $this->fixturePath('Discovery/TypedChannel'),
            $this->fixturePath('Discovery/ExplicitInputChannel'),
            $this->fixturePath('Discovery/InternalHandler'),
        ]);

        self::assertSame([
            CreateUser::class => CreateUserHandler::class,
            'users.lookup' => ExplicitQueryHandler::class,
            'users.create' => ExplicitCommandHandler::class,
        ], $data['channel_handler_map']);

        self::assertSame([
            CreateUserHandler::class => [
                'type' => HandlerType::CommandHandler,
                'output_channel' => '',
            ],
            ExplicitQueryHandler::class => [
                'type' => HandlerType::QueryHandler,
                'output_channel' => '',
            ],
            ExplicitCommandHandler::class => [
                'type' => HandlerType::CommandHandler,
                'output_channel' => 'audit.store',
            ],
        ], $data['handlers']);

        self::assertSame([
            'audit.store' => [
                'class' => StoreAuditTrail::class,
                'output_channel' => 'audit.publish',
            ],
            'audit.publish' => [
                'class' => PublishAuditTrail::class,
                'output_channel' => '',
            ],
        ], $data['internal_handlers']);
    }

    public function test_discover_uses_typed_parameter_as_input_channel(): void
    {
        // When no explicit input channel is set, it should be derived from the single handle() parameter type.
        $data = Reflector::discoverMediatorClasses([
            $this->fixturePath('Discovery/TypedChannel'),
        ]);

        self::assertSame(CreateUserHandler::class, $data['channel_handler_map'][CreateUser::class]);
    }

    public function test_discover_uses_explicit_input_channel_from_attribute(): void
    {
        // An explicit input channel from the attribute must take precedence over the payload class type.
        $data = Reflector::discoverMediatorClasses([
            $this->fixturePath('Discovery/ExplicitInputChannel'),
        ]);

        self::assertSame(ExplicitCommandHandler::class, $data['channel_handler_map']['users.create']);
        self::assertSame(ExplicitQueryHandler::class, $data['channel_handler_map']['users.lookup']);
        self::assertArrayNotHasKey(GenericPayload::class, $data['channel_handler_map']);
    }

    public function test_discover_registers_all_input_channels_from_union_type(): void
    {
        // A union type should register the handler for each supported message class.
        $data = Reflector::discoverMediatorClasses([
            $this->fixturePath('Discovery/UnionChannel'),
        ]);

        self::assertSame(UpsertContentHandler::class, $data['channel_handler_map'][CreatePost::class]);
        self::assertSame(UpsertContentHandler::class, $data['channel_handler_map'][PublishPost::class]);
    }

    #[DataProvider('invalidDiscoveryCases')]
    public function test_discover_throws_for_invalid_handlers(string $fixtureDirectory, array $expectedMessageParts): void
    {
        // For invalid discovery scenarios, assert meaningful message fragments instead of the full exact text.
        $this->assertExceptionMessageContainsParts(
            InvalidHandlerException::class,
            fn (): array => Reflector::discoverMediatorClasses([
                $this->fixturePath("Discovery/Invalid/{$fixtureDirectory}"),
            ]),
            $expectedMessageParts,
        );
    }

    #[DataProvider('validateHandlerCases')]
    public function test_validate_handler_enforces_handler_contract(string $handlerClass, ?array $expectedMessageParts): void
    {
        // validateHandler() enforces the base structural contract shared by all handler classes.
        if ($expectedMessageParts === null) {
            Reflector::validateHandler($handlerClass);
            self::assertTrue(true);

            return;
        }

        $this->assertExceptionMessageContainsParts(
            InvalidHandlerException::class,
            fn (): bool => Reflector::validateHandler($handlerClass),
            $expectedMessageParts,
        );
    }

    public function test_get_pipelines_merges_global_and_local_pipelines_in_order(): void
    {
        // Expected order: global -> type-specific -> local attributes.
        $this->setMediatorPipelines(
            global: [AppendAuditPipeline::class],
            command: [AppendMetadataPipeline::class],
            query: [RemoveCommandPipeline::class],
        );

        self::assertSame([
            AppendAuditPipeline::class,
            AppendMetadataPipeline::class,
            RemoveCommandPipeline::class . ':command',
        ], Reflector::getPipelines(GlobalPipelineHandler::class, HandlerType::CommandHandler));
    }

    public function test_get_pipelines_excludes_selected_global_pipeline(): void
    {
        // WithoutGlobalPipeline should remove only the selected global pipeline and keep the rest intact.
        $this->setMediatorPipelines(
            global: [AppendAuditPipeline::class],
            command: [AppendMetadataPipeline::class],
            query: [],
        );

        self::assertSame([
            AppendMetadataPipeline::class,
            RemoveCommandPipeline::class,
        ], Reflector::getPipelines(WithoutOneGlobalHandler::class, HandlerType::CommandHandler));
    }

    public function test_get_pipelines_can_disable_all_global_pipelines(): void
    {
        // WithoutAllGlobalPipelines should leave only the handler-specific local pipelines.
        $this->setMediatorPipelines(
            global: [AppendAuditPipeline::class],
            command: [AppendMetadataPipeline::class],
            query: [RemoveCommandPipeline::class],
        );

        self::assertSame([
            RemoveCommandPipeline::class . ':local',
        ], Reflector::getPipelines(WithoutAllGlobalsHandler::class, HandlerType::QueryHandler));
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function invalidDiscoveryCases(): iterable
    {
        yield 'intersection type' => [
            'IntersectionType',
            [
                'Intersection types for the $payload parameter of the DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\IntersectionType\\IntersectionTypeHandler::handle() method is not supported, if the input channel is not specified via the attribute.',
            ],
        ];

        yield 'nullable parameter without explicit input channel' => [
            'NullableParameter',
            [
                'The $payload parameter of the DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\NullableParameter\\NullableParameterHandler::handle() method cannot be nullable, if the input channel is not specified via the attribute.',
            ],
        ];

        yield 'missing handle parameters' => [
            'NoParameters',
            [
                'The DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\NoParameters\\NoParametersHandler::handle() method must have a typed parameter, or specify the input channel via the attribute.',
            ],
        ];

        yield 'too many parameters' => [
            'TooManyParameters',
            [
                'The DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\TooManyParameters\\TooManyParametersHandler::handle() method must not have more than one parameter.',
            ],
        ];

        yield 'too many parameters with explicit input channel' => [
            'ExplicitInputChannelTooManyParameters',
            [
                'The DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\ExplicitInputChannelTooManyParameters\\ExplicitInputChannelTooManyParametersHandler::handle() method must not have more than one parameter.',
            ],
        ];

        yield 'builtin parameter type' => [
            'BuiltinType',
            [
                'The $payload parameter of the DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\BuiltinType\\BuiltinTypeHandler::handle() method can only be typed using a class, if the input channel is not specified via the attribute.',
            ],
        ];

        yield 'missing class in type hint' => [
            'MissingClassType',
            [
                'The $payload parameter of the DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\MissingClassType\\MissingClassTypeHandler::handle() method has type DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\MissingClassType\\MissingPayload, but no class with that name was found.',
            ],
        ];

        yield 'duplicate input channel' => [
            'DuplicateInputChannel',
            [
                "Duplicate input channel or message class 'shared.key' detected for classes",
                'DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\DuplicateInputChannel\\FirstDuplicateHandler',
                'DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\DuplicateInputChannel\\SecondDuplicateHandler',
            ],
        ];

        yield 'duplicate internal channel' => [
            'DuplicateInternalChannel',
            [
                "Duplicate internal handler input channel 'audit.shared' detected for classes",
                'DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\DuplicateInternalChannel\\FirstInternalHandler',
                'DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\DuplicateInternalChannel\\SecondInternalHandler',
            ],
        ];

        yield 'multiple handler attributes' => [
            'MultipleAttributes',
            [
                'The DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\MultipleAttributes\\MultipleAttributesHandler class cannot have multiple handler attributes.',
            ],
        ];

        yield 'empty internal channel' => [
            'EmptyInternalChannel',
            [
                'The internal handler DifferentUniverse\\CqbusMediator\\Tests\\Fixtures\\Reflector\\Discovery\\Invalid\\EmptyInternalChannel\\EmptyInternalChannelHandler must specify an input channel and the channel value must not be the empty string.',
            ],
        ];
    }

    /**
     * @return iterable<string, array{class-string, list<string>|null}>
     */
    public static function validateHandlerCases(): iterable
    {
        yield 'valid handler' => [ValidConcreteHandler::class, null];
        yield 'non instantiable handler' => [
            NonInstantiableHandler::class,
            [
                NonInstantiableHandler::class,
                'must be instantiable',
            ],
        ];
        yield 'missing handle method' => [
            WithoutHandleHandler::class,
            [
                WithoutHandleHandler::class,
                'must have a handle method',
            ],
        ];
        yield 'private handle method' => [
            PrivateHandleHandler::class,
            [
                PrivateHandleHandler::class . '::handle()',
                'must be public',
            ],
        ];
        yield 'static handle method' => [
            StaticHandleHandler::class,
            [
                StaticHandleHandler::class . '::handle()',
                'must not be static',
            ],
        ];
    }

    private function fixturePath(string $suffix): string
    {
        return \dirname(__DIR__, 2) . "/Fixtures/Reflector/{$suffix}";
    }

    /**
     * @param list<class-string|string> $global
     * @param list<class-string|string> $command
     * @param list<class-string|string> $query
     */
    private function setMediatorPipelines(array $global, array $command, array $query): void
    {
        MediatorConfig::flushCachedPipelines();

        \config()->set('mediator.global_pipelines', $global);
        \config()->set('mediator.command_pipelines', $command);
        \config()->set('mediator.query_pipelines', $query);
    }
}
