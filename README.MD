Stap 1: site starten met single container.
Docker desktop vereist.
1: docker build -t pco-site .
2: docker run -d --name pco-site -p 8080:80 -v pco-database:/var/www/html/database pco-site: container draaien
3: docker exec pco-site php /var/www/html/migrate.php: database migraten
4: docker stop pco-site stop container
5: docker rm pco-site: verwijder container
Stap 2: gebruik docker compose
1: docker compose up -d: draai docker-compose.yml
2: docker compose exec app php /var/www/html/migrate.php: migrate database
3: docker compose down: stop container
stap 3: sql in een aparte container
1: docker compose up -d --build: start container
2: docker compose down: stop container
