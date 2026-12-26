<?php

namespace Drupal\Tests\multiaccess\Controller\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\multiaccess\Controller\MultiAccessLoginLink;

/**
 * Test MultiAccessLoginLink.
 *
 * @group multiaccess
 */
#[Group('multiaccess')]
class MultiAccessLoginLinkTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(MultiAccessLoginLink::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
