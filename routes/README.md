# Enrutamiento Web de la Aplicación (`routes`)

## Propósito
El archivo `routes/web.php` define todos los puntos de entrada HTTP del simulador, asociando cada URI con su respectivo controlador y aplicando las capas de middleware necesarias.

---

## Seguridad y Middleware `auth`
Las rutas se encuentran divididas en dos zonas de acceso:

### 1. Zona Pública (Sin Autenticación)
- `/`: Bienvenida institucional (`welcome.blade.php`).
- `/login`: Formulario de acceso.
- `/registro`: Formulario de alta.
- Endpoints de procesamiento (`/validar-registro`, `/iniciar-sesion`) protegidos con limitación de tasa `throttle:6,1` (máximo 6 intentos por minuto).

### 2. Zona Protegida (Grupo `middleware(['auth'])`)
Garantiza que cualquier usuario no autenticado sea interceptado y redirigido al login antes de acceder al simulador:
- Gestión de Usuario: `/perfil`, `/perfil/editar`, `/logout`.
- Proceso del Simulador: `/empresa`, `/oferta`, `/recursos`, `/materiales`, `/calculos-producto`, `/calculos-servicio`, `/resumen`.
- Reporte Documental: `/resumen/pdf`.

---

## Mapa de Flujo de Navegación del Simulador
```mermaid
flowchart LR
    Login[Login / Registro] --> Dashboard[Dashboard]
    Dashboard --> Empresa[Crear Empresa /empresa]
    Empresa --> Oferta[Definir Oferta /oferta]
    Oferta --> Recursos[Recursos Financieros /recursos]
    Recursos --> Materiales[Captura Materiales /materiales]
    Materiales --> Calculos[Motor de Cálculo /calculos-*]
    Calculos --> Resumen[Resumen Consolidado /resumen]
    Resumen --> PDF[Descarga Reporte PDF /resumen/pdf]
```
