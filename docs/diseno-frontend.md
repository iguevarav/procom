# Diseño de frontend de Procom

La interfaz utiliza Tabler 1.8.4 y Bootstrap 5 integrado en Tabler. Las vistas siguen usando Laravel Blade. Los estilos y el JavaScript se compilan con Vite y se sirven localmente, sin depender de CDN, jQuery, Select2 o AdminLTE.

## Dirección visual

- Menú lateral azul oscuro `#13243b`, fondo claro `#f5f7fb` y superficies blancas.
- Azul principal `#2463eb`; verde para aprobaciones y registros activos, ámbar para pendientes y existencias reducidas, rojo para anulación y errores.
- Texto y etiquetas de estado acompañan siempre a los colores.
- Tipografía del sistema, jerarquía contenida y números tabulares para importes.
- Bordes suaves, sombras discretas y espaciado consistente.
- Navegación por operación, directorio y catálogos, con página activa identificada.
- En móvil, navegación plegable, campos apilados y tablas con desplazamiento horizontal propio.

Los valores comunes y ajustes de Tabler están en `resources/css/app.css`. El JavaScript global está en `resources/js/app.js`; Tabler aporta una sola implementación de los componentes Bootstrap.

## Componentes compartidos

| Componente Blade | Uso |
| --- | --- |
| `x-layout` | Estructura autenticada, navegación, usuario, mensajes y recursos Vite |
| `x-auth-layout` | Inicio de sesión, recuperación y confirmación de contraseña |
| `x-page-header` | Título, descripción y acciones de la página |
| `x-card` | Sección con encabezado, contenido y pie opcionales |
| `x-button` | Acciones principales, secundarias, peligrosas y enlaces |
| `x-field` | Campo o selector, etiqueta, valor anterior, ayuda y error accesible |
| `x-table` | Tabla adaptable, encabezados, columnas numéricas y estado vacío |
| `x-status` | Estado con texto, color y marcador |
| `x-search` | Búsqueda con filtro conservado y opción para limpiar |
| `x-pagination` | Resumen y navegación de páginas en español |
| `x-feedback` | Resultado de operaciones y resumen de errores |
| `x-form-actions` | Cancelar, guardar y nota de campos obligatorios |
| `x-delete-button` | Formulario DELETE con CSRF y confirmación |
| `x-modal` | Modal Bootstrap 5 con título y acciones uniformes |
| `x-stat` | Indicador del dashboard |
| `x-record-index` | Estructura común de los listados del directorio |
| `x-empty-state` | Listado sin registros o sin resultados |
| `x-icon` | Iconos SVG locales, sin fuentes o peticiones externas |

Ejemplo de pantalla:

```blade
<x-layout title="Productos" section="Inventario">
    <x-page-header title="Productos" description="Organiza tu catálogo.">
        <x-button :href="route('productos.create')" icon="plus">Nuevo producto</x-button>
    </x-page-header>
    <x-card title="Información del producto">
        <x-field name="nombre" label="Nombre del producto" required maxlength="255" />
    </x-card>
</x-layout>
```

## Reglas de consistencia

1. Crear pantallas con los componentes comunes. Evitar estilos en línea y variantes particulares de botones o campos.
2. Colocar la acción de creación en el encabezado de los listados. Usar texto junto a los iconos de acciones.
3. Reservar modales para registros pequeños de catálogos; usar páginas para productos, personas y órdenes.
4. Mostrar importes como `S/ 1,234.50`, alineados a la derecha. Los valores enviados por formularios mantienen el formato decimal sin separadores de miles.
5. Conservar filtros y datos anteriores tras un error. Los errores se muestran junto al campo y en el resumen.
6. Usar atributos `data-bs-*` para Bootstrap 5. No importar una segunda copia de Bootstrap ni sus estilos además de Tabler.
7. Mantener las autorizaciones del servidor y `@can` en las acciones de compras. La apariencia no concede permisos.
8. Comprobar teclado, foco, etiquetas, estados vacíos, nombres largos y móvil al agregar un módulo.

## Dashboard

Los indicadores proceden de la base de datos: importe de compras aprobadas cuya fecha de compra cae en el mes actual, órdenes pendientes, productos activos y proveedores activos. También se muestran las seis órdenes más recientes y hasta cuatro productos activos con stock de hasta cinco unidades, indicando expresamente ese umbral.

No se generan indicadores aleatorios ni se modifica el stock al aprobar compras.

## Desarrollo y despliegue

```sh
composer install
npm ci
npm run build
php artisan optimize:clear
php artisan test
npm test
```

Para desarrollo con recarga de recursos, ejecutar `npm run dev` junto con el servidor Laravel. El rediseño no agrega migraciones de base de datos. Las migraciones de los controles de acceso y compras de la revisión anterior siguen siendo necesarias en instalaciones que aún no las tengan.

Las vistas anteriores de catálogos y formularios que quedaron sin uso se retiraron. Los recursos estáticos heredados de `public/vendor` no se cargan desde las pantallas nuevas y pueden retirarse por separado al actualizar el empaquetado del despliegue.

Referencias: [instalación de Tabler](https://docs.tabler.io/ui/getting-started/installation), [modales de Bootstrap 5](https://getbootstrap.com/docs/5.3/components/modal/).
