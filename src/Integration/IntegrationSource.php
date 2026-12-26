<?php

namespace Drupal\multiaccess\Integration;

use Drupal\multiaccess\RoleMapping\RoleMappingInterface;

/**
 * An integration source.
 */
class IntegrationSource extends IntegrationHalf implements IntegrationSourceInterface {

  /**
   * The role mapping.
   *
   * @var \Drupal\multiaccess\RoleMapping\RoleMappingInterface
   */
  protected $roleMapping;

  /**
   * The destination public url.
   *
   * @var string
   */
  protected $publicUrl;

  /**
   * Whether links to privileged accounts are allowed for all source users.
   *
   * @var bool
   */
  protected $allowPrivilegedLogin = FALSE;

  /**
   * {@inheritdoc}
   */
  public function allowPrivilegedLogin() : bool {
    return $this->allowPrivilegedLogin;
  }

  /**
   * {@inheritdoc}
   */
  public function fixLoginLinkDomain(string $loginLink) : string {
    return $this->getPublicUrl() . preg_replace('/^[a-z]*:\/\/[^\/]*/', '', $loginLink);
  }

  /**
   * {@inheritdoc}
   */
  public function getPublicUrl() : string {
    return $this->publicUrl;
  }

  /**
   * Constructor.
   *
   * @param string $uuid
   *   The UUID for this integration.
   * @param \Drupal\multiaccess\RoleMapping\RoleMappingInterface $roleMapping
   *   The destination URL.
   * @param string $remotePublicKey
   *   The remote public key.
   * @param string $localPrivateKey
   *   The local private key.
   * @param string $publicUrl
   *   The public url.
   * @param bool $allowPrivilegedLogin
   *   Whether to allow login links to privileged accounts even if the role
   *   mapping does not grant a privileged role.
   */
  public function __construct(string $uuid, RoleMappingInterface $roleMapping, string $remotePublicKey, string $localPrivateKey, string $publicUrl, bool $allowPrivilegedLogin = FALSE) {
    $this->roleMapping = $roleMapping;
    $this->publicUrl = $publicUrl;
    $this->allowPrivilegedLogin = $allowPrivilegedLogin;
    parent::__construct(
      uuid: $uuid,
      localPrivateKey: $localPrivateKey,
      remotePublicKey: $remotePublicKey,
    );
  }

  /**
   * {@inheritdoc}
   */
  public function remoteLocation() : string {
    return 'sources';
  }

  /**
   * {@inheritdoc}
   */
  public function localLocation() : string {
    return 'destinations';
  }

  /**
   * {@inheritdoc}
   */
  public function getRoleMapping() : RoleMappingInterface {
    return $this->roleMapping;
  }

  /**
   * {@inheritdoc}
   */
  public function settingsFileContents() {
    return array_merge([
      '["public_url"] = "' . $this->publicUrl . '";',
    ], parent::settingsFileContents(), $this->getRoleMapping()->format());
  }

}
