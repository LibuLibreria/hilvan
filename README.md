# Hilvan

Gestor personal de contactos. Symfony 7.4 en el servidor (API JSON) y Vue 3 + Element Plus en el navegador.

Por ahora hace una sola cosa: guardar personas (nombre, apellidos, fecha de nacimiento y observaciones), verlas en un listado, editarlas y borrarlas.

> **Sin login todavía.** Cualquiera que llegue a la URL ve y cambia los datos. Úsalo solo en tu ordenador hasta que se añada la autenticación.

## Requisitos

- PHP 8.2 o superior, con las extensiones `pdo_sqlite`, `intl` y `ctype`
- Composer
- Node.js 20 o superior y npm
- (Opcional) [Symfony CLI](https://symfony.com/download) para el servidor local

## Puesta en marcha

```bash
composer install
npm install
npm run build                               # compila el frontend en public/build
php bin/console doctrine:migrations:migrate # crea var/data_dev.db
symfony serve                               # o: php -S 127.0.0.1:8000 -t public
```

Abre <http://127.0.0.1:8000>.

Para tener unas cuantas personas inventadas con las que probar:

```bash
php bin/console doctrine:fixtures:load   # ojo: vacía la base de datos antes
```

Mientras cambias código del frontend, `npm run watch` recompila al guardar.

## Dónde está cada cosa

| Qué | Dónde |
| --- | --- |
| Entidad `Persona` | `src/Entity/Persona.php` |
| API JSON (`/api/personas`) | `src/Controller/Api/PersonaController.php` |
| Página que carga Vue | `src/Controller/AppController.php` y `templates/app.html.twig` |
| Aplicación Vue | `assets/app.js` y `assets/vue/` |
| Migraciones | `migrations/` |
| Tests | `tests/` (`php bin/phpunit`) |

### API

| Método | Ruta | Hace |
| --- | --- | --- |
| GET | `/api/personas` | Lista todas |
| GET | `/api/personas/{id}` | Una persona |
| POST | `/api/personas` | Crea (201) |
| PUT | `/api/personas/{id}` | Actualiza |
| DELETE | `/api/personas/{id}` | Borra (204) |

Las fechas van en formato `AAAA-MM-DD`. Si los datos no son válidos, la respuesta es un 422 con `{"errores": {"campo": ["mensaje"]}}`.

## Datos personales

La base de datos es un fichero SQLite en `var/`. Está en `.gitignore`, igual que cualquier `*.db` o `*.sqlite`: el repositorio es público y nunca debe contener contactos reales. Haz tus copias de seguridad de ese fichero por otro lado.
