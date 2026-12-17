<?php

declare(strict_types=1);

namespace Traffman\Sdk\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use Traffman\Sdk\Exception\ValidationException;
use Traffman\Sdk\Model\Chart;
use Traffman\Sdk\Model\ClientIam;
use Traffman\Sdk\Model\ConfirmationResult;
use Traffman\Sdk\Model\ResponseModel;
use Traffman\Sdk\Model\TargetedContentItem;
use Traffman\Sdk\Testing\MockTransport;
use Traffman\Sdk\Tests\Support\Fixtures;
use Traffman\Sdk\Tests\Support\TestCase;

final class ModelTest extends TestCase
{
    public function testRawKeepsTheFieldsTheSdkDoesNotMap(): void
    {
        $data = array_replace_recursive(Fixtures::iam(), [
            'newField' => ['enabled' => true],
            'subscription' => ['newSubscriptionField' => 42],
        ]);

        $iam = ClientIam::fromArray($data);

        self::assertSame($data, $iam->raw);
        self::assertSame(['enabled' => true], $iam->raw['newField']);
        self::assertSame(42, $iam->subscription->raw['newSubscriptionField']);
        self::assertSame('pro', $iam->subscription->raw['type']);
        self::assertNotNull($iam->version);
        self::assertSame(['required' => '1.0.0', 'preferable' => '1.2.0'], $iam->version->raw);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, bool, ?string}>
     */
    public static function contentBlockStates(): iterable
    {
        yield 'not placed yet' => [['idle' => false, 'lastRequestedAt' => null], false, null];
        yield 'works' => [
            ['idle' => false, 'lastRequestedAt' => '2026-11-21T10:00:00+00:00'],
            false,
            '2026-11-21T10:00:00+00:00',
        ];
        yield 'stopped working' => [
            ['idle' => true, 'lastRequestedAt' => '2026-11-17T08:30:00+00:00'],
            true,
            '2026-11-17T08:30:00+00:00',
        ];
    }

    /**
     * @param array<string, mixed> $contentBlock
     */
    #[DataProvider('contentBlockStates')]
    public function testContentBlockStates(array $contentBlock, bool $idle, ?string $lastRequestedAt): void
    {
        $data = array_replace(Fixtures::iam(), ['contentBlock' => $contentBlock]);

        $iam = ClientIam::fromArray($data);

        self::assertSame($idle, $iam->contentBlock->idle);
        self::assertSame($lastRequestedAt, $iam->contentBlock->lastRequestedAt?->format(DATE_ATOM));
        self::assertSame($contentBlock, $iam->contentBlock->raw);
    }

    public function testSettingsContentLanguageOfALaterApiVersionIsNull(): void
    {
        $data = array_replace_recursive(Fixtures::iam(), ['settings' => ['contentLanguage' => 99]]);

        $iam = ClientIam::fromArray($data);

        self::assertNull($iam->settings->contentLanguage);
        self::assertSame(99, $iam->settings->raw['contentLanguage']);
        self::assertSame(['travel', 'food'], $iam->settings->contentTopicTags);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, ?array{string, int, int}}>
     */
    public static function targetedContentItemImages(): iterable
    {
        yield 'with the image' => [
            [
                'image' => [
                    'url' => 'https://media.traffman.com/content/ab/cd/abcd.webp',
                    'width' => 640,
                    'height' => 360,
                ],
            ],
            ['https://media.traffman.com/content/ab/cd/abcd.webp', 640, 360],
        ];
        yield 'without the image' => [['image' => null], null];
        yield 'without the image field' => [[], null];
    }

    /**
     * @param array<string, mixed> $image
     * @param ?array{string, int, int} $expectedImage
     */
    #[DataProvider('targetedContentItemImages')]
    public function testTargetedContentItemImage(array $image, ?array $expectedImage): void
    {
        $data = ['id' => 'redirect-1', 'language' => 'en', 'title' => 'Title', 'content' => 'Content'] + $image;

        $item = TargetedContentItem::fromArray($data);

        self::assertSame('Title', $item->title);
        self::assertSame($data, $item->raw);

        if ($expectedImage === null) {
            self::assertNull($item->image);
        } else {
            self::assertNotNull($item->image);
            self::assertSame($expectedImage, [$item->image->url, $item->image->width, $item->image->height]);
            self::assertSame($image['image'], $item->image->raw);
        }
    }

    /**
     * Each model of the response data keeps its unmapped fields in `raw`, so a model with `raw` is the one
     * built from the response, which has to be built the same way as the others.
     */
    public function testResponseModelsExtendResponseModel(): void
    {
        $models = 0;

        foreach (glob(__DIR__ . '/../../src/Model/*.php') ?: [] as $file) {
            /** @var class-string $className */
            $className = 'Traffman\\Sdk\\Model\\' . basename($file, '.php');
            $class = new ReflectionClass($className);

            if ($class->isAbstract() || !$class->hasProperty('raw')) {
                continue;
            }

            self::assertTrue($class->isSubclassOf(ResponseModel::class), $class->getName());
            self::assertTrue($class->isFinal(), $class->getName());

            $models++;
        }

        self::assertGreaterThan(20, $models);
    }

    public function testRawOfTheListItems(): void
    {
        $data = array_replace_recursive(Fixtures::chart(), ['datasets' => [['color' => '#ff0000']]]);

        $chart = Chart::fromArray($data);

        self::assertSame($data, $chart->raw);
        self::assertSame('#ff0000', $chart->datasets[0]->raw['color']);
        self::assertSame(['name' => 3, 'values' => [1, 4]], $chart->datasets[1]->raw);
    }

    public function testRawOfTheModelsReturnedByResources(): void
    {
        $data = array_replace_recursive(Fixtures::dashboard(), [
            'banner' => 'Black Friday',
            'notices' => [['dismissible' => true]],
        ]);
        $this->transport->append(MockTransport::json($data));

        $dashboard = $this->createClient()->client()->dashboard();

        self::assertSame('Black Friday', $dashboard->raw['banner']);
        self::assertTrue($dashboard->notices[0]->raw['dismissible']);
        self::assertSame(109.25, $dashboard->points->raw['total']);
    }

    public function testRawOfTheModelsWithDerivedFields(): void
    {
        $data = ['message' => 'Already confirmed.', 'id' => self::CLIENT_ID];

        $result = ConfirmationResult::fromArray($data);

        self::assertTrue($result->alreadyConfirmed);
        self::assertSame($data, $result->raw);
    }

    public function testRawOfTheViolations(): void
    {
        $violation = ['path' => 'blacklistWords[0]', 'message' => 'Too short.', 'code' => 'too_short'];
        $this->transport->append(MockTransport::json([
            'code' => 'request.validation.failed',
            'message' => 'Validation failed.',
            'violations' => [$violation],
        ], 400));

        try {
            $this->createClient()->content()->pushedExternalIds();
            self::fail('No exception was thrown.');
        } catch (ValidationException $e) {
            self::assertSame($violation, $e->getViolations()[0]->raw);
        }
    }
}
