<?php

namespace Drupal\Tests\multiaccess\Integration\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\multiaccess\Integration\IntegrationHalf;

/**
 * Test IntegrationHalf.
 *
 * @group multiaccess
 */
#[Group('multiaccess')]
class IntegrationHalfTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(IntegrationHalf::class)
      ->onlyMethods([
        'remoteLocation',
        'localLocation',
      ])
      ->disableOriginalConstructor()
      ->getMock();

    $object->method('remoteLocation')
      ->willReturn('remote');

    $object->method('localLocation')
      ->willReturn('local');

    $this->assertTrue(is_object($object));
  }

}
