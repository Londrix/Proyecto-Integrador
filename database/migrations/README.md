# Esquema de Migraciones DDL (`database/migrations`)

## Propósito
Las migraciones constituyen el control de versiones de la base de datos MySQL de Azzienda. Permiten recrear de manera determinista y reproducible la totalidad del catálogo relacional.

---

## Orden Estricto de Ejecución
Debido a las dependencias de integridad referencial (`FOREIGN KEY`), las migraciones deben ejecutarse en el siguiente orden secuencial:

1. `0001_01_01_000000_create_users_table.php`: Crea tablas de infraestructura `users`, `password_reset_tokens` y `sessions`.
2. `0001_01_01_000001_create_cache_table.php`: Crea tablas para el driver de caché.
3. `0001_01_01_000002_create_jobs_table.php`: Tablas para colas y trabajos en segundo plano.
4. `2026_02_25_024350_empresa.php`: Crea la tabla `empresa` con llave foránea hacia `users.id` (`ON DELETE CASCADE`).
5. `2026_02_25_024352_create_oferta_table.php`: Crea `oferta` con clave foránea a `empresa.id_empresa` (`ON DELETE CASCADE`).
6. `2026_02_26_194114_materiales.php`: Crea `materiales` con clave foránea referenciando a `empresa.id_empresa`.
7. `2026_05_25_200240_recursos_servicio.php`: Crea `recursos_servicio` vinculada a `empresa.id_empresa`.
8. `2026_05_25_201419_recursos_producto.php`: Crea `recursos_producto` vinculada a `empresa.id_empresa`.

---

## Comandos de Mantenimiento de Base de Datos
- **Ejecutar migraciones pendientes:**
  ```bash
  php artisan migrate
  ```
- **Reconstruir la base de datos desde cero (Borrado completo y migración fresca):**
  ```bash
  php artisan migrate:fresh
  ```
- **Reconstruir la base de datos y sembrar datos de prueba:**
  ```bash
  php artisan migrate:fresh --seed
  ```
