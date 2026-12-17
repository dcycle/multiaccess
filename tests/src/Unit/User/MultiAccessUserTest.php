<?php

namespace Drupal\Tests\multiaccess\User\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\multiaccess\User\MultiAccessUser;

/**
 * Test MultiAccessUser.
 *
 * @group multiaccess
 */
#[Group('multiaccess')]
class MultiAccessUserTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(MultiAccessUser::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
