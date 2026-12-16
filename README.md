# Procom / SISGECOM

Sistema de gestión de compras con Laravel 12, PHP 8.2 o superior, Blade y Tabler (Bootstrap 5).
Incluye productos, categorías, marcas, unidades, clientes, empleados, cargos, proveedores y órdenes de compra.

## Preparación

Requisitos: PHP de 64 bits con OpenSSL, mbstring, DOM/XML, fileinfo y PDO para MySQL o SQLite; Composer; Node.js 22 y npm.

1. Ejecutar `composer install` y `npm ci` desde la raíz.
2. Copiar `.env.example` a `.env` y configurar una base de datos propia.
   La plantilla utiliza MySQL. Para desarrollo aislado se puede usar SQLite:
   `DB_CONNECTION=sqlite` y `DB_DATABASE=/ruta/absoluta/procom.sqlite`;
   crear antes el archivo vacío.
3. Ejecutar `php artisan key:generate`.
4. En una instalación nueva, ejecutar `php artisan migrate --seed`.
5. Crear una cuenta administrativa con `php artisan procom:user admin@example.com --admin`.
   El comando solicita nombre y contraseña oculta; no crea contraseñas predeterminadas.
6. Ejecutar `npm run build` y `php artisan serve`. Abrir la dirección que indique Artisan.

En Windows, comprobar `php --ini` y `php -m` si Composer o las pruebas indican extensiones ausentes.
Se debe utilizar el mismo ejecutable PHP para Composer, Artisan y PHPUnit.
La interfaz utiliza Tabler 1.8.4, que integra Bootstrap 5. Vite compila los estilos y JavaScript locales; ejecutar `npm run build` antes de usar la aplicación sin el servidor de desarrollo. El cálculo de órdenes está en `public/js/orden-compra.js`. No se cargan jQuery, Select2 ni estilos de AdminLTE.

## Cuentas y permisos

El registro público está deshabilitado. Un usuario autenticado puede mantener catálogos y crear, consultar, editar o eliminar órdenes pendientes. Solo un administrador puede aprobarlas.

- Crear operador: `php artisan procom:user operador@example.com`.
- Crear administrador: `php artisan procom:user admin@example.com --admin`.
- Para una cuenta existente, el mismo comando solicita confirmación y cambia únicamente su rol.
- Las cuentas anteriores a la migración reciben el rol de operador. El rol no es asignable desde formularios.
- La aprobación queda registrada con usuario y fecha. Las órdenes aprobadas no se pueden editar, borrar ni aprobar nuevamente, tampoco desde una cuenta administradora.
- Las aprobaciones históricas conservan su estado, sin inventar un aprobador ni una fecha.

## Reglas de compras

- Los nuevos empleados, proveedores y productos asignados a una orden deben estar activos.
- Al editar se pueden conservar las referencias originales aunque hayan sido anuladas después.
- Cada producto aparece una sola vez; se permiten hasta 100 líneas y cantidades enteras positivas.
- El costo de una nueva línea debe coincidir con el costo vigente del producto.
  Una línea existente puede conservar el precio histórico o tomar el costo vigente.
  Los precios enviados desde el navegador se comprueban de nuevo en el servidor.
- Los importes se calculan en centavos enteros, con hasta dos decimales.
  El total y el subtotal por línea no pueden superar S/ 99 999 999,99.
- El alta, actualización, eliminación y aprobación se ejecutan en transacciones.
  La aprobación y las modificaciones bloquean la cabecera para volver a comprobar su estado.
- El correlativo se asigna desde una secuencia persistente protegida por bloqueo de fila en MySQL.
  Eliminar una orden no disminuye la secuencia.
- Aprobar no aumenta el stock: la recepción de mercadería es un proceso distinto que todavía no está implementado.

## Actualización de una instalación existente

Respaldar la base y aplicar los cambios en una ventana de mantenimiento.
Instalar las dependencias del archivo de bloqueo y ejecutar `php artisan migrate`;
no usar `migrate:fresh` sobre datos que deban conservarse.

Las migraciones nuevas agregan el rol, los datos de aprobación, la secuencia y la descripción opcional de productos.
La secuencia se inicializa tomando el mayor ID o sufijo OC encontrado.
Si se emitieron números superiores que después se eliminaron antes de esta actualización, ajustar `document_sequences.last_number` al mayor número histórico emitido antes de reabrir el sistema.
Los números eliminados antes de incorporar la secuencia no pueden reconstruirse a partir de la base actual.

Asignar el rol administrador a las cuentas responsables mediante `procom:user`.
Después ejecutar `npm run build`, `php artisan optimize:clear` y, si corresponde al despliegue,
`php artisan config:cache` y `php artisan view:cache`.
En producción configurar `APP_DEBUG=false`, URL y conexión propias, y publicar únicamente el directorio `public/`.

## Verificación

```sh
composer validate --strict
php artisan test
npm test
npm run build
php artisan view:cache
```

Las pruebas PHP usan SQLite en memoria por defecto, una clave exclusiva de pruebas, sesiones en memoria y correo de prueba.
No utilizan la base configurada en .env mientras no se reemplacen las variables de phpunit.xml desde el entorno.

Para ejecutar también contra MySQL, crear una base desechable e indicar
`DB_CONNECTION=mysql`, `DB_DATABASE=procom_test`, host, puerto, usuario y contraseña en el entorno del proceso de pruebas.
La suite reconstruye esa base: debe ser exclusiva para pruebas.
El workflow de GitHub Actions ejecuta SQLite y MySQL 8.4, además de la compilación y la prueba de JavaScript.

La suite verifica acceso anónimo, permisos y auditoría de aprobación, bloqueo de órdenes aprobadas,
reversión tras fallos, correlativos, precisión monetaria, validaciones, referencias históricas,
búsquedas, paginación, relaciones, rutas, modales y escape de nombres de productos.

## Referencias técnicas

Se usan las APIs de [autorización](https://laravel.com/php/docs/12.x/authorization),
[validación](https://laravel.com/php/docs/12.x/validation) y
[transacciones](https://laravel.com/php/docs/12.x/database) de Laravel.

## Diseño de interfaz

El sistema comparte componentes Blade para el layout, encabezados, botones, campos, tarjetas, tablas, estados, paginación, modales, mensajes y acciones de formularios. La guía está en `docs/diseno-frontend.md`.
