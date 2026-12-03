# ci-api-laravel

API Laravel mínima con integración continua en GitHub Actions. Práctica 4.2, despliegue y
automatización de flujos (Implementación e Integración de Software, ULEAM).

## Endpoint

| Método | Ruta          | Respuesta                                                        |
|--------|---------------|------------------------------------------------------------------|
| GET    | `/api/health` | `200` con `{"status":"ok","service":"...","timestamp":"..."}`    |

## Pruebas

- `tests/Feature/HealthEndpointTest.php`: `/api/health` responde 200, JSON y `status = ok`.
- `tests/Feature/ApiNotFoundTest.php`: una ruta inexistente bajo `/api` responde 404 en JSON y
  `/api/health` rechaza `POST` con 405.

## Pipeline (`.github/workflows/ci.yml`)

1. Se dispara en cada `push` y en cada `pull_request` hacia `main`.
2. Job `verificar` (ubuntu-latest): PHP 8.4, `composer validate`, caché de Composer,
   `composer install`, `php -l`, copia de `.env.example` a `.env`, `key:generate` y `php artisan test`.
3. Job `deploy`: depende de `verificar` (`needs`) y solo corre en un `push` a `main`. Empaqueta
   el commit como artefacto y simula el despliegue.

## Ejecución local con Docker (sin PHP en el host)

```bash
docker run --rm -v "$PWD:/src:ro" php:8.4-cli bash -c '
  apt-get update -qq && apt-get install -y -qq git unzip > /dev/null &&
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer &&
  cp -r /src /tmp/app && cd /tmp/app &&
  composer install --no-interaction --prefer-dist &&
  cp .env.example .env && php artisan key:generate && php artisan test'
```

El repositorio no incluye `.env`, `vendor/` ni credenciales.
