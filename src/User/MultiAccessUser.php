<?php

namespace Drupal\multiaccess\User;

use Drupal\user\OneTimeAuthentication;
use Drupal\user\UserInterface;

/**
 * A Drupal user.
 */
class MultiAccessUser implements MultiAccessUserInterface {

  /**
   * The user object.
   *
   * @var \Drupal\user\UserInterface
   */
  protected $drupalUser;

  /**
   * {@inheritdoc}
   */
  public function getRoles() : array {
    return $this->drupalUser->getRoles();
  }

  /**
   * {@inheritdoc}
   */
  public function email() : string {
    return $this->drupalUser->getEmail();
  }

  /**
   * {@inheritdoc}
   */
  public function id() : int {
    return $this->drupalUser->id();
  }

  /**
   * Make sure the user has these roles and save it.
   *
   * @param array $roles
   *   Array of roles.
   */
  public function addRolesAndSave(array $roles) {
    $existingRoles = $this->getRoles();
    $mustSave = FALSE;

    foreach ($roles as $role) {
      if (!in_array($role, $existingRoles)) {
        $mustSave = TRUE;
        $this->drupalUser->addRole($role);
      }
    }

    if ($mustSave) {
      $this->drupalUser->save();
    }
  }

  /**
   * Constructor.
   *
   * @param \Drupal\user\UserInterface $drupalUser
   *   The Drupal user object.
   * @param array $roles
   *   Roles this user must have.
   */
  public function __construct(UserInterface $drupalUser, array $roles = []) {
    $this->drupalUser = $drupalUser;
    $this->addRolesAndSave($roles);
  }

  /**
   * {@inheritdoc}
   */
  public function getLoginLink() : string {
    // The link must log the user in immediately. Otherwise, if it is followed
    // by ?destination=..., Drupal redirects to the destination before login.
    // @phpstan-ignore-next-line
    return \Drupal::service(OneTimeAuthentication::class)->generateOneTimeLoginUrl($this->drupalUser, immediate: TRUE)->toString();
  }

}
