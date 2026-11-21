# Capa de Modelos Eloquent (`app/Models`)

## Propósito
Los modelos representan la capa de dominio de Azzienda. Cada clase hereda de `Illuminate\Database\Eloquent\Model` y mapea una tabla del esquema relacional de MySQL mediante el patrón *Active Record*.

---

## Convenciones de Llaves Primarias y Mapeo
A diferencia de las convenciones predeterminadas de Laravel (`id`), la base de datos de Azzienda utiliza llaves primarias explícitas para las entidades principales:
- `Empresa.php`: `$primaryKey = 'id_empresa';`
- `Oferta.php`: `$primaryKey = 'id_oferta';`
- `Materiales.php`: `$primaryKey = 'id_materiales';`
- `RecursosProducto.php` / `RecursosServicio.php`: `$primaryKey = 'id';`

---

## Seguridad Contra Asignación Masiva
Todos los modelos declaran estrictamente la propiedad protegida `$fillable`, previniendo vulnerabilidades de inyección de parámetros no autorizados (*Mass Assignment Vulnerability* según directrices OWASP).

---

## Mapa de Relaciones Eloquent
```mermaid
flowchart LR
    User[User] -->|hasMany| Empresa[Empresa]
    Empresa -->|belongsTo| User
    Empresa -->|hasMany| Oferta[Oferta]
    Empresa -->|hasMany| Materiales[Materiales]
    Empresa -->|hasOne| RecursosProducto[RecursosProducto]
    Empresa -->|hasOne| RecursosServicio[RecursosServicio]
    Oferta -->|belongsTo| Empresa
    Materiales -->|belongsTo| Empresa
```
