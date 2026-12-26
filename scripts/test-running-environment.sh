#!/bin/bash
#
# Run some checks on a running environment
#
set -e

echo '=> Running tests on a running environment.'

echo 'Make sure we can create a new integration'
docker compose exec drupal_source /bin/bash -c './modules/custom/multiaccess/scripts/lib/docker-resources/create-test-integration.sh'

echo 'Make sure login links work, and that privileged accounts are protected'
docker compose exec -T drupal_source /bin/bash -c './modules/custom/multiaccess/scripts/lib/docker-resources/test-login-links.sh'

echo 'Test the running environment'
docker compose exec drupal_source /bin/bash -c 'drush ev "multiaccess_selftest();"'
