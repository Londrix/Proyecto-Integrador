# Azzienda - Simulador Interactivo de Negocios y Evaluación Financiera

Bienvenido al repositorio oficial de **Azzienda**, una plataforma web desarrollada en **Laravel 11**, **PHP 8.2+**, **MySQL**, **Blade** y **JavaScript Vanilla**. Azzienda permite a emprendedores y estudiantes universitarios simular la constitución de una empresa, evaluar la viabilidad de productos y servicios, gestionar insumos y proyectar márgenes de ganancia y precios de venta óptimos sin riesgo económico real.

---

## Arquitectura General
El proyecto sigue el estándar de diseño **Modelo-Vista-Controlador (MVC)** proveído por el framework Laravel:
- **Backend:** PHP 8.2+ bajo Laravel 11.x, garantizando seguridad perimetral (CSRF, Hashing Bcrypt, prevención de SQL Injection).
- **Base de Datos:** MySQL 8.0 relacional con integridad referencial estricta y cascada de eliminación.
- **Frontend:** Vistas dinámicas en Blade combinadas con JavaScript Vanilla reactivo para cálculos en tiempo real en el cliente.
- **Reportes:** Exportación ejecutiva a PDF mediante `barryvdh/laravel-dompdf`.

---

## Requisitos del Sistema
- **PHP:** >= 8.2 con extensiones activas (`pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `xml`, `curl`, `ctype`, `json`).
- **Gestor de dependencias:** Composer 2.x
- **Base de Datos:** MySQL 8.0+ o MariaDB 10.4+
- **Node.js y NPM:** Node.js 18+ (opcional para compilación de assets Vite)

---

## Guía de Instalación y Despliegue Local

Sigue estos pasos secuenciales en tu terminal para clonar y ejecutar el simulador localmente:

### 1. Clonar el repositorio
```bash
git clone https://github.com/tu-usuario/proyecto_integrador.git
cd proyecto_integrador
```

### 2. Instalar dependencias de PHP
```bash
composer install
```

### 3. Configurar archivo de variables de entorno
Copia el archivo de plantilla `.env.example` a `.env`:
```bash
cp .env.example .env
```
Edita `.env` con los parámetros de conexión de tu servidor MySQL local:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=azzienda_db
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 4. Generar la llave de la aplicación
```bash
php artisan key:generate
```

### 5. Ejecutar migraciones de la base de datos
Asegúrate de haber creado previamente la base de datos `azzienda_db` en tu motor MySQL y ejecuta:
```bash
php artisan migrate
```

### 6. Iniciar el servidor de desarrollo local
```bash
php artisan serve
```
La aplicación estará disponible inmediatamente en tu navegador web en: `http://localhost:8000`

---

## Comandos Frecuentes de Git para el Proyecto
- `git status`: Consulta el estado actual de los archivos modificados.
- `git add .`: Añade todos los archivos modificados al área de preparación (*staging area*).
- `git commit -m "Mensaje descriptivo"`: Confirma los cambios con una descripción clara de la tarea o módulo trabajado.
- `git pull origin main`: Descarga y fusiona los últimos cambios desde el repositorio remoto.
- `git push origin main`: Envía los commits locales al repositorio central.
- `git checkout -b feature/nombre-rama`: Crea y cambia a una nueva rama de desarrollo para trabajar en paralelo.

---

## Equipo de Desarrollo (Instituto Tecnológico Superior de Lerdo - ITESL)
- **Ana María Valenzuela Villegas** – C20231342
- **Alondra Guadalupe Ramírez Ramírez** – 232310323
- **Jesús Manuel Hernández Martínez** – 232310402
