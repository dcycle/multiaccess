#!/bin/bash
#
# Follow login links to the destination. Run on the source container after
# create-test-integration.sh.
#
set -e

SETTINGS=/do-not-commit/test-integration/unversioned-settings.php
EMAIL=multiaccess-test@example.com
COOKIES="$(mktemp)"
trap 'rm -f "$COOKIES"' EXIT

# Follow a login link, and make sure we end up on the user edit page.
function assert_logs_in() {
  rm -f "$COOKIES"
  local link result
  link="$(drush ev "multiaccess_get_remote_uli_for_first_destination('$1', '/user/edit');")"
  result="$(curl -sS -L -o /dev/null -c "$COOKIES" -b "$COOKIES" -w '%{http_code} %{url_effective}' "$link")"
  if [[ ! "$result" =~ ^200\ .*/user/[0-9]+/edit ]]; then
    >&2 echo "Login link for $1 did not log us in; we ended up at: $result"
    exit 1
  fi
  echo "Login link for $1 works."
}

# Avoid stale cached settings (opcache) on the destination webserver.
sleep 3

drush user:information --mail="$EMAIL" > /dev/null 2>&1 || drush user:create multiaccess-test --mail="$EMAIL"
assert_logs_in "$EMAIL"

ROOT_EMAIL="$(drush ev 'print(multiaccess()->getUserOneEmail());')"
if OUTPUT="$(drush ev "multiaccess_get_remote_uli_for_first_destination('$ROOT_EMAIL');" 2>&1)"; then
  >&2 echo "The destination should refuse login links to user 1 by default."
  exit 1
fi
if [[ "$OUTPUT" != *"The request could not be processed"* ]]; then
  >&2 echo "Unexpected error when requesting a login link to user 1: $OUTPUT"
  exit 1
fi
echo "Login link for user 1 is refused by default."

cat >> "$SETTINGS" <<'PHP'
foreach (array_keys($config["multiaccess.unversioned"]["sources"]) as $uuid) {
  $config["multiaccess.unversioned"]["sources"][$uuid]["allow_privileged_login"] = TRUE;
}
PHP
sleep 3
assert_logs_in "$ROOT_EMAIL"

RESPONSE="$(curl -sS -d source=does-not-exist -d ping=ping http://webserver_destination/api/multiaccess/v1/ping)"
if [[ "$RESPONSE" != *"could not be processed"* ]] || [[ "$RESPONSE" == *"Try:"* ]]; then
  >&2 echo "Unexpected response to an invalid request: $RESPONSE"
  exit 1
fi
echo "Errors do not leak details."
