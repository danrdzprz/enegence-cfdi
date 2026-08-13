php artisan passport:install
docker-compose build --no-cache

docker-compose run --rm npm run prod
docker-compose run --rm npm install


make a database restore

cat ~/Descargas/flujo_merca_stage.sql | docker exec -i flujo-db mysql -u flujo --password=secret flujo

docker exec CONTAINER mysqldump --no-create-info --complete-insert -u flujo-db --password=flujo-db flujo-db > backup.sql


docker exec -ti transport-db bash
docker-compose build --no-cache
docker cp  :
composer install --no-dev --working-dir=/var/www/html
composer install --working-dir=/var/www/html

php artisan migrate:fresh --env=testing