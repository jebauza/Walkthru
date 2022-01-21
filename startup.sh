/opt/plesk/php/7.3/bin/php composer.phar install
/opt/plesk/php/7.3/bin/php composer.phar dump-autoload
/opt/plesk/php/7.3/bin/php artisan config:clear
/opt/plesk/php/7.3/bin/php artisan cache:clear
/opt/plesk/php/7.3/bin/php artisan launch:deploy
