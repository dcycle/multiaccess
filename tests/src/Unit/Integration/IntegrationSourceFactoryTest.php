<?php

namespace Drupal\Tests\multiaccess\Integration\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\multiaccess\Integration\IntegrationSourceFactory;

/**
 * Test IntegrationSourceFactory.
 *
 * @group multiaccess
 */
#[Group('multiaccess')]
class IntegrationSourceFactoryTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(IntegrationSourceFactory::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
