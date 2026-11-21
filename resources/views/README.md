# Capa de Vistas y Plantillas Blade (`resources/views`)

## Propósito
Este directorio contiene la interfaz gráfica de usuario (GUI) del simulador, maquetada mediante el motor de plantillas **Blade** de Laravel.

---

## Jerarquía y Herencia de Layouts
Las interfaces derivan de la plantilla maestra ubicada en `resources/views/layouts/app.blade.php`:
- `@extends('layouts.app')`: Hereda la estructura base, meta-etiquetas responsivas y hojas de estilo compartidas.
- `@section('content')`: Inyecta el contenido dinámico específico de cada pantalla.
- `@yield('scripts')`: Permite inyectar bloques de lógica JavaScript propios de la vista (como calculadoras reactivas o validaciones).

---

## Convenciones de Formularios
1. **Protección CSRF Obligatoria:** Todo formulario HTML con verbo `POST` incluye la directiva `@csrf` para generar el token de sincronización de sesión.
2. **Simulación de Verbos HTTP:** En formularios de actualización se incluye `@method('PUT')`.
3. **Preservación de Entradas:** Los inputs integran la función `old('campo')` para conservar los datos ante fallas de validación.
4. **Notificaciones de Error:** Se utiliza el componente `@if ($errors->any())` y `@if (session('error'))` para feedback visual inmediato.

---

## Reactividad en Cliente (JavaScript Vanilla)
En formularios complejos como `materiales.blade.php` y `calculos.blade.php`, se utilizan arreglos indexados `materiales[index][campo]` capturados mediante eventos `oninput` y manipulaciones directas del DOM, asegurando máxima fluidez y bajo consumo de memoria en el navegador.
