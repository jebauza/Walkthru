/opt/plesk/php/8.1/bin/php composer.phar install
/opt/plesk/php/8.1/bin/php composer.phar dump-autoload
/opt/plesk/php/8.1/bin/php artisan config:clear
/opt/plesk/php/8.1/bin/php artisan cache:clear
/opt/plesk/php/8.1/bin/php artisan launch:deploy
