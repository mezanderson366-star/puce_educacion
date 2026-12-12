# PUCE Educación

## Descripción del proyecto

PUCE Educación es un sistema de gestión educativa desarrollado como proyecto académico. Su propósito es facilitar la administración de la información y los procesos educativos.

## Tecnologías utilizadas

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- WAMP
- Git y GitHub

## Estructura del proyecto

```text
puce_educacion/
├── database/
│   ├── inventario_educacion.sql   (BD completa, incluye tbl_usuarios)
│   └── usuarios.sql               (solo la tabla de usuarios del login)
├── includes/
│   ├── funciones.php              (sesión, conexión, mensajes, token)
│   ├── iconos.php                 (iconos SVG)
│   ├── encabezado.php             (barra superior y menú lateral)
│   └── pie.php                    (toasts y script)
├── js/
│   └── toast.js                   (toasts informativos)
├── conexion.php
├── estilos.css
├── index.php                      (redirige al login o al dashboard)
├── login.php
├── logout.php
├── dashboard.php
├── trabajadores.php               (registro de trabajadores)
├── inventario.php                 (registro de bienes)
└── README.md
```

## Acceso de prueba

- Usuario: `admin`
- Contraseña: `admin123` (guardada cifrada con `password_hash`)

## Requisitos

- WAMP Server.
- PHP.
- MySQL.
- Navegador web.

## Instalación

1. Clonar el repositorio de GitHub.
2. Copiar el proyecto dentro de la carpeta `www` de WAMP.
3. Iniciar los servicios de Apache y MySQL.
4. Crear la base de datos en phpMyAdmin.
5. Importar el archivo SQL ubicado en la carpeta `database`.
6. Configurar la conexión en `conexion.php`.
7. Abrir el proyecto desde el navegador:

```text
http://localhost/puce_educacion/

```
```Dominio del Sitio en la Web
https://edubien.infy.click/index.php
```


## Trabajo colaborativo

El proyecto utiliza Git y GitHub para gestionar versiones y facilitar el trabajo colaborativo entre los integrantes del equipo.

## Autores

Anderson Meza & Jandry López
