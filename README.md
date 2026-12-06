# CinéTech

Plateforme de catalogue de films (Symfony, Doctrine, Twig). Projet réalisé en solo.

## Installation
```bash
git clone https://github.com/Shinn221/symfony.git
cd symfony
composer install
```

Créer `.env.local` puis le copier en `.env.test.local` (pour les tests) :
```
DATABASE_URL="mysql://root:@127.0.0.1:3306/cinetech?serverVersion=8.0.30&charset=utf8mb4"
```

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
symfony server:start -d
```

## Comptes de test
- Admin : admin@cinetech.fr / admin123
- Utilisateur : user@cinetech.fr / user123

## Tests
```bash
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate -n --env=test
php bin/phpunit
```