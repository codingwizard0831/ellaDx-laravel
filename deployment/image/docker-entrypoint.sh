#/bin/sh
echo "Migrating database\n"
mkdir -vp /var/www/fifty410/storage/logs
php artisan migrate --force
#php artisan up
chown -R nginx:nginx /var/www/fifty410/storage/
chmod -R 755 /var/www/fifty410/storage/
echo "Restarting fpm\n"
echo "Starting services\n"

echo "start fpm"
/etc/init.d/php8.3-fpm start
# echo "start cron"
# cron
echo "start nginx"
nginx -g "daemon off;"

echo "Nginx ended\n"

exit 1
