<?php

namespace Drupal\multiaccess_uli_ui\Hook;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for multiaccess_uli_ui.
 */
class MultiaccessUliUiHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help($route_name, \Drupal\Core\Routing\RouteMatchInterface $route_match) {

    switch ($route_name) {
    // Main module help for the multiaccess module.
      case 'help.page.multiaccess_uli_ui':
        $output = '';
        $output .= '<h2>' . $this->t('Drupal Multiaccess') . '</h2>';
        $output .= '<p>';
        $output .= '<p>' . $this->t('Encrypted communication between Drupal sites, for example to allow users logged into one Drupal site to access other Drupal sites via a one-time login link.') . '</p>';
        $output .= '<p>' . $this->t('The setup, meant for developers who have access to drush on the command line, is described on the project page on drupal.org.') . '</p>';
        $output .= '<p>' . $this->t('If this module is properly set up, you can go to /user/UID/multiaccess (where UID is the users user id) and access external sites.') . '</p>';
        $output .= $this->t('Visit the <a href=":project_link">Multiaccess project page</a> on Drupal.org for more information.', [
          ':project_link' => 'https://www.drupal.org/project/multiaccess',
        ]);
        $output .= '</p>';
        return $output;
    }

  }

}
