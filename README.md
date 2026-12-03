
# Sistema web de gestión de productos y pedidos

La aplicación permite a pequeños comerciantes administrar su
catalogo y gestionar sus pedidos.

## Tecnologias utilizadas

- PHP 8.3
- Laravel 13
- SQLite
- Eloquent ORM
- Blade
- HTML, CSS y JavaScript Vanilla
- PHPUnit
- Git

## Instalacion

### Requisitos

- PHP 8.3 o superior.
- Composer.
- Extensiones PHP requeridas por Laravel, incluyendo SQLite.
- Git.

### Configuración del proyecto

Clonar el repositorio y acceder a su directorio.

Instalar las dependencias:

```bash
composer install
```

Crear el archivo de configuración:

```bash
cp .env.example .env
php artisan key:generate
```

Configurar SQLite en el archivo `.env`:

```env
DB_CONNECTION=sqlite
```

Crear la base de datos y ejecutar las migraciones:

```bash
touch database/database.sqlite
php artisan migrate
```

Iniciar el servidor:

```bash
php artisan serve
```

Acceder desde el navegador a:

http://localhost:8000

## Funcionalidades

### Gestion de productos

- Registro de productos.
- Consulta del catalogo.
- Busqueda por nombre.
- Edicion de informacion.
- Activacion y desactivacion.
- Eliminación logica.
- Control de precios y existencias.

### Gestión de pedidos

- Registro de pedidos con uno o varios productos.
- Calculo dinamico del total estimado.
- Calculo del total definitivo en el servidor.
- Descuento automatico de inventario.
- Consulta del historial y detalle de pedidos.
- Actualizacion de estados.
- Restitución de inventario por cancelacion.

### Dashboard

- Cantidad de productos activos.
- Alertas de inventario bajo.
- Pedidos pendientes, en preparación y entregados.
- Valor acumulado de pedidos entregados.
- Pedidos recientes.

## Arquitectura

La aplicación utiliza el patrón MVC proporcionado por Laravel.

- Modelos: representan las entidades y sus relaciones.
- Controladores: gestionan las solicitudes HTTP, validaciones
  y reglas de negocio.
- Vistas: presentan la información mediante Blade.
- Rutas: conectan las solicitudes con los controladores.
- Migraciones: definen la estructura de la base de datos.

Se priorizo una arquitectura sencilla y proporcional al
alcance del proyecto.

## Modelo de datos

```mermaid
erDiagram
    PRODUCTOS ||--o{ DETALLE_PEDIDOS : contiene
    PEDIDOS ||--|{ DETALLE_PEDIDOS : incluye

    PRODUCTOS {
        int id PK
        string nombre
        text descripcion
        string categoria
        int precio
        int stock
        boolean activo
        datetime deleted_at
    }

    PEDIDOS {
        int id PK
        string cliente
        string direccion
        int total
        string estado
        datetime created_at
    }

    DETALLE_PEDIDOS {
        int id PK
        int pedido_id FK
        int producto_id FK
        string nombre_producto
        int cantidad
        int precio_unitario
        int subtotal
    }
```

La entidad detalle_pedidos permite representar la relación
entre productos y pedidos, almacenando las cantidades y
los precios correspondientes a cada compra.

## Ciclo de vida de un pedido

```mermaid
stateDiagram-v2
    [*] --> Pendiente
    Pendiente --> En_preparacion
    En_preparacion --> En_camino
    En_camino --> Entregado
    Pendiente --> Cancelado
    En_preparacion --> Cancelado
    Entregado --> [*]
    Cancelado --> [*]
```

Los estados entregado y cancelado son terminales.

## Reglas de negocio

- El precio debe ser mayor que cero y la cantidad disponible no puede ser negativa.
- Solo se pueden solicitar productos activos y cantidades enteras positivas que no superen el inventario disponible.
- Cada pedido debe contener al menos un producto. El total corresponde a la suma del precio por la cantidad de cada producto.
- Al registrar un pedido, se debe descontar la cantidad correspondiente del inventario.
- Al cancelar un pedido pendiente o en preparación, se debe devolver el inventario una sola vez.
- Los pedidos entregados o cancelados no podran cambiar de estado.
- La eliminacion de productos no debe afectar la informacion historica de los pedidos.


## Dificultades y soluciones

### Consistencia del inventario

Durante el registro de pedidos era necesario garantizar que,
si uno de los productos no tenía suficiente inventario,
ninguna modificación parcial permaneciera en la base de datos.

Se utilizaron transacciones mediante DB::transaction().
Si ocurre un error, las operaciones realizadas dentro de la
transacción se revierten mediante rollback.

También se implementó un descuento condicionado a la
disponibilidad de stock.

### Integridad histórica

Modificar el nombre o precio de un producto no debe alterar
la información de pedidos registrados anteriormente.

Por esta razon, cada detalle conserva el nombre del producto,
su precio unitario y el subtotal correspondiente a la compra.

Se implemento SoftDeletes para evitar la eliminación fisica
de productos que forman parte del historial comercial.

### Cancelación de pedidos

La cancelacion representa una operación de compensación,
debido a que el pedido original ya fue registrado.

La actualización del estado y la restitución del inventario
se ejecutan dentro de una misma transacción.

Se restringieron las transiciones permitidas para impedir
cancelaciones repetidas y restituciones duplicadas.

## Pruebas automatizadas

Ejecutar:

```bash
php artisan test
```

Escenarios implementados:

- Aislamiento de la base de datos de pruebas.
- Registro correcto de un pedido.
- Calculo del total y descuento de inventario.
- Rollback por stock insuficiente.
- Rechazo de transiciones invalidas.
- Cancelacion y restitucion de inventario.
- Prevención de doble cancelación.
- Carga del dashboard.

Las pruebas utilizan SQLite en memoria y RefreshDatabase
para evitar modificaciones sobre los datos locales.

## Capturas de pantalla

Las evidencias visuales de la aplicación se encuentran
en el directorio docs/capturas.

## Mejoras futuras

- Autenticacion y autorizacion por roles.
- Paginacion de productos y pedidos.
- Filtros avanzados.
- API REST.
- Reportes comerciales.
- Pruebas de concurrencia y mayor cobertura automatizada.

## Autor

David Rafael Solano Jimenez

Ingeniería de Sistemas — Universidad Simón Bolívar.

