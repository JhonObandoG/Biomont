# Biomont Theme

Tema personalizado de WordPress para Laboratorios Biomont - Investigación, producción y comercialización de productos veterinarios.

## Características

- Diseño responsive y moderno
- Sección de productos destacados
- Catálogo por especies animales
- Sección de distribuidores
- Formulario de suscripción a newsletter
- Menú de navegación personalizable
- Footer con información de contacto y redes sociales
- Soporte para imágenes destacadas
- Soporte para logo personalizado

## Instalación

1. Sube la carpeta `biomont-theme` a `wp-content/themes/`
2. Activa el tema desde el panel de administración de WordPress (Apariencia > Temas)
3. Configura el menú principal desde Apariencia > Menús
4. Configura el logo personalizado desde Personalizar > Identidad del sitio

## Estructura de Archivos

```
biomont-theme/
├── style.css          # Estilos principales del tema
├── functions.php      # Funciones y configuración del tema
├── header.php         # Cabecera del sitio
├── footer.php         # Pie de página
├── index.php          # Template principal para listado de posts
├── front-page.php     # Template para la página de inicio
├── page.php           # Template para páginas estáticas
├── single.php         # Template para entradas individuales
├── 404.php            # Template para página de error 404
├── js/
│   └── main.js        # JavaScript del tema
└── README.md          # Este archivo
```

## Personalización

### Colores

Los colores principales se pueden modificar en `style.css` mediante las variables CSS:

```css
:root {
    --primary-color: #1a5f3f;
    --secondary-color: #2d8659;
    --accent-color: #ff6b35;
}
```

### Menús

El tema soporta dos ubicaciones de menú:
- **Menú Principal**: Navegación principal del sitio
- **Menú Footer**: Menú del pie de página

### Widgets

El tema incluye áreas de widgets para:
- Sidebar Principal
- Footer 1, 2, 3

## Secciones de la Página de Inicio

1. **Hero Section**: Banner principal con mensaje de aniversario
2. **Productos Destacados**: Grid de productos principales
3. **Productos por Especies**: Catálogo organizado por tipo de animal
4. **Distribuidores**: Logos de tiendas asociadas
5. **Newsletter**: Formulario de suscripción
6. **Secciones Adicionales**: Visitas veterinarias y Centro de Canje

## Requisitos

- WordPress 6.0 o superior
- PHP 7.4 o superior

## Soporte

Para más información, visita: https://biomont.com.pe/

