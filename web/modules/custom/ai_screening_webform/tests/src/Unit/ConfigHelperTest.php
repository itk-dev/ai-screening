<?php

declare(strict_types=1);

namespace Drupal\Tests\ai_screening_webform\Unit;

use Drupal\ai_screening_webform\ConfigHelper;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\ImmutableConfig;
use Drupal\Core\Config\StorageInterface;
use Drupal\Core\Config\TypedConfigManagerInterface;
use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

/**
 * Test description.
 */
#[Group('ai_screening_webform')]
final class ConfigHelperTest extends UnitTestCase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $container = new ContainerBuilder();
    \Drupal::setContainer($container);

    $configName = 'ai_screening_webform.webform_element_settings';
    $config = new ImmutableConfig(
      name: $configName,
      storage:  $this->getMockBuilder(StorageInterface::class)
        ->disableOriginalConstructor()
        ->getMock(),
      event_dispatcher: $this->getMockBuilder(EventDispatcherInterface::class)
        ->disableOriginalConstructor()
        ->getMock(),
      typed_config: $this->getMockBuilder(TypedConfigManagerInterface::class)
        ->disableOriginalConstructor()
        ->getMock(),
    );
    $config->initWithData([
      'webform' => [
        'my_webform' => [
          'element' => [
            'my_element' => [
              'title' => 'My overridden title',
            ],
            'another_element' => [
              'help_title' => 'Help on another element',
            ],
          ],
        ],
      ],
    ]);
    $configFactory = $this->getMockBuilder(ConfigFactoryInterface::class)
      ->disableOriginalConstructor()
      ->getMock();
    $configFactory
      ->expects(self::any())
      ->method('get')
      ->with($configName)
      ->willReturn($config);
    $container->set('config.factory', $configFactory);

    $configHelper = $this->getMockBuilder(ConfigHelper::class)
      ->disableOriginalConstructor()
      ->getMock();
    $configHelper
      ->expects($this->any())
      ->method('getOverrideValues')
      ->with('my_webform', 'my_element')
      ->willReturn([
        'title' => 'My overridden title',
      ]);
    $container->set(ConfigHelper::class, new ConfigHelper($configFactory));
  }

  /**
   * Tests getOverrideValues.
   */
  public function testGetOverrideValues(): void {
    $configHelper = \Drupal::service(ConfigHelper::class);

    $actual = $configHelper->getOverrideValues('no_such_webform', 'my_element');
    $this->assertNull($actual);

    $actual = $configHelper->getOverrideValues('my_webform', 'no_such_element');
    $this->assertNull($actual);

    $expected = [
      'title' => 'My overridden title',
    ];
    $actual = $configHelper->getOverrideValues('my_webform', 'my_element');
    $this->assertEquals($expected, $actual);

    $expected = [
      'help_title' => 'Help on another element',
    ];
    $actual = $configHelper->getOverrideValues('my_webform', 'another_element');
    $this->assertEquals($expected, $actual);
  }

}
