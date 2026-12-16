# Generated PHP package checks for v0.56.1
set -euo pipefail
find lib tests -name '*.php' -print0 | xargs -0 -n 1 php -l
composer validate --strict
composer install --no-interaction --no-progress --no-plugins --no-scripts
php tests/smoke.php
