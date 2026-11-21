# Capa de Controladores (`app/Http/Controllers`)

## Propósito
Este directorio alberga los controladores del sistema, responsables de orquestar el flujo de peticiones HTTP, coordinar las reglas de negocio, interactuar con los Modelos Eloquent y despachar las respuestas visuales (vistas Blade) o descargas binarias (PDF).

---

## Flujo de Ejecución y Manejo de Sesión
El simulador opera mediante un asistente guiado paso a paso (*Wizard Flow*). Para garantizar el aislamiento de los datos entre diferentes empresas del mismo usuario, se utilizan variables de sesión seguras:
- `session('id_empresa')`: Identificador primario de la empresa activa sobre la que se está simulando.
- `session('id_oferta')`: Identificador de la propuesta comercial (`Producto` o `Servicio`).

Los controladores verifican la presencia obligatoria de estas variables en sesión antes de permitir el acceso a las etapas de captura financiera o cálculo.

---

## Reglas Financieras y de Negocio Clave
1. **Validación Presupuestal:** En `MaterialesController@guardar`, la inversión total en insumos ($\sum \text{cantidad} \times \text{precio}$) se audita contra el `monto_inicial` configurado en `recursos_producto` o `recursos_servicio`. Si excede el capital disponible, la transacción se aborta con error informativo.
2. **Margen Asintótico:** En `ProductoController` y `ServicioController`, el margen de utilidad está delimitado a `max:99.99%`. Esto previene divisiones por cero en la fórmula de margen sobre venta:
   $$\text{Precio} = \frac{\text{Costo}}{1 - (\text{Margen} / 100)}$$

---

## Directorio de Controladores
- `LoginController.php`: Registro con encriptación Bcrypt, inicio de sesión seguro con regeneración de ID y logout.
- `DashboardController.php`: Panel con listado de tarjetas de empresas creadas por el usuario autenticado.
- `EmpresaController.php`: Registro de razón social y sector económico (`giro`).
- `OfertaController.php`: Bifurcación entre modelo de Producto o Servicio.
- `FinanzasController.php`: Registro de capital inicial y costos fijos de operación.
- `MaterialesController.php`: Inserción transaccional atómica (`DB::beginTransaction`) de insumos dinámicos.
- `ProductoController.php`: Motor matemático para cálculo de costo unitario y precio en bienes físicos.
- `ServicioController.php`: Motor matemático para deducción de tarifas por hora efectiva y costos de mano de obra.
- `ResumenController.php`: Consolidación del modelo de negocio y exportación a PDF vía `barryvdh/laravel-dompdf`.
- `PerfilController.php`: Mantenimiento y actualización de datos personales y contraseñas.
- `TerminosController.php`: Despliegue y validación de políticas y términos del servicio.
- `PreguntasController.php`: Base de soporte interactivo (FAQ).
