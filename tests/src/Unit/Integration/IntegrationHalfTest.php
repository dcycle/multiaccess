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
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
