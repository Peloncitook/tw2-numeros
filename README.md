# Generador de Números Aleatorios

Aplicación PHP orientada a objetos compatible con PHP 7.4.

## Requisitos

- Docker + docker-compose
- Puerto 8082 mapeado

## Estructura

```
html/noo/
├── index.php              # Punto de entrada
├── src/
│   ├── Request.php        # Manejo y validación de entrada HTTP
│   ├── RandomGenerator.php # Generación de números aleatorios
│   ├── Renderer.php       # Renderizado de vistas
│   └── App.php            # Controlador principal (PRG)
├── views/
│   ├── form.php           # Fragmento HTML del formulario
│   └── results.php        # Fragmento HTML de resultados
└── README.md
```

## Instalación

1. Colocar esta carpeta en `./html/noo/` del proyecto que contiene `docker-compose.yml`
2. Ejecutar `docker-compose up -d`
3. Abrir http://localhost:8082/noo/

## Uso

- Ingresar cantidad de números (n): entero entre 1 y 1000
- Valor mínimo (opcional): por defecto 1
- Valor máximo (opcional): por defecto 10000
- Click en "Generar" para ver la tabla de números aleatorios con estadísticas

## Características

- Patrón PRG (Post/Redirect/Get) para evitar reenvíos del formulario
- Validación servidor de todos los parámetros
- Salida HTML escapada para prevenir XSS
- Sin dependencias externas (sin Composer)
- Compatible con PHP 7.4
