# Sistema de Gestion de Gallinas

Aplicacion web para administrar una produccion avicola pequena o mediana. Permite registrar lotes de gallinas, produccion diaria de huevos, alimentacion, ventas, gastos y reportes basicos.

El proyecto esta dividido en tres partes:

- Frontend: React + Vite + CoreUI.
- Backend: PHP puro servido con Apache/XAMPP.
- Base de datos: MySQL/MariaDB en XAMPP.

## Requisitos

- XAMPP con Apache y MySQL activos.
- Node.js y npm.
- Navegador web.

## Estructura del proyecto

```text
gallinas/
  backend/
    config/
      database.php
    helpers/
      http.php
    modules/
      alimentacion.php
      gastos.php
      lotes.php
      produccion.php
      reportes.php
      usuarios.php
      ventas.php
    index.php
  public/
  src/
    config/
      api.js
    services/
      gestionService.js
    views/
      alimentacion/
      dashboard/
      gastos/
      lotes/
      produccion/
      ventas/
  database_mysql.sql
  package.json
  vite.config.mjs
```

## Base de datos

El archivo [database_mysql.sql](database_mysql.sql) crea la base de datos `gallinas`, sus tablas, llaves foraneas y datos iniciales.

Tablas principales:

- `estado`
- `tipo_usuario`
- `usuario`
- `lote`
- `lote_usuario`
- `tipo_huevo`
- `conteo_huevo`
- `tipo_conteo_huevo`
- `alimento`
- `ventas`
- `categoria_gasto`
- `gastos`
- `detalles_gasto`

Para importar la base desde terminal:

```bash
C:\xampp\mysql\bin\mysql.exe -u root --execute="SOURCE C:/Users/PC/Desktop/universidad/gallinas/database_mysql.sql"
```

Tambien se puede importar desde phpMyAdmin seleccionando el archivo `database_mysql.sql`.

## Backend PHP

El backend esta en la carpeta `backend/`. Para que Apache lo sirva con XAMPP, debe existir una copia en:

```text
C:\xampp\htdocs\gallinas-api
```

URL del endpoint:

```text
http://localhost/gallinas-api/index.php
```

El archivo principal [backend/index.php](backend/index.php) funciona como router. Recibe peticiones `POST` con JSON:

```json
{
  "modulo": "lotes",
  "accion": "listar"
}
```

Formato de respuesta:

```json
{
  "success": true,
  "data": [],
  "error": null
}
```

### Archivos del backend

- [backend/config/database.php](backend/config/database.php): conexion PDO a MySQL.
- [backend/helpers/http.php](backend/helpers/http.php): lectura del JSON, validaciones y respuestas.
- [backend/modules/lotes.php](backend/modules/lotes.php): CRUD de lotes.
- [backend/modules/produccion.php](backend/modules/produccion.php): produccion diaria, tipos de huevo y lotes activos.
- [backend/modules/alimentacion.php](backend/modules/alimentacion.php): registros de alimentacion.
- [backend/modules/ventas.php](backend/modules/ventas.php): registro de ventas.
- [backend/modules/gastos.php](backend/modules/gastos.php): gastos y categorias.
- [backend/modules/reportes.php](backend/modules/reportes.php): resumen mensual.
- [backend/modules/usuarios.php](backend/modules/usuarios.php): administracion de usuarios.

## Frontend

El frontend esta hecho con React, Vite y CoreUI.

Instalar dependencias:

```bash
npm install
```

Levantar servidor de desarrollo:

```bash
npm run dev
```

Por defecto Vite usa:

```text
http://localhost:3000
```

Compilar para produccion:

```bash
npm run build
```

El frontend consume el backend configurado en [src/config/api.js](src/config/api.js):

```js
GESTION_ENDPOINT: 'http://localhost/gallinas-api/index.php'
```

## Login actual

El login actual es local en el frontend:

```text
Usuario: admin
Clave: 12345
```

Este login solo protege la interfaz del navegador. Para una version productiva se debe implementar autenticacion real en el backend.

## Modulos de la aplicacion

### Dashboard

Pantalla inicial con accesos a los modulos principales.

### Lotes

Permite crear, listar, editar y eliminar lotes de gallinas.

Campos principales:

- Cantidad de gallinas.
- Fecha de inicio.
- Fecha de fin.
- Estado.

### Produccion diaria

Permite registrar el conteo diario de huevos por lote.

Campos principales:

- Lote.
- Fecha.
- Huevos buenos.
- Huevos danados.
- Tipo de huevo.

### Alimentacion

Permite registrar alimento usado por lote.

Campos principales:

- Lote.
- Tipo de alimento.
- Fecha.
- Cantidad en kg.
- Estado.
- Observaciones.

### Ventas

Permite registrar ventas de panales.

Campos principales:

- Fecha.
- Cliente.
- Cantidad de panales.
- Precio por panal.
- Total.
- Observaciones.

### Gastos

Permite registrar gastos por categoria.

Categorias iniciales:

- Alimentacion.
- Medicamentos.
- Mantenimiento.
- Servicios.
- Otros.

### Administracion de usuarios

Permite crear, listar, editar y eliminar usuarios en la tabla `usuario`.

Campos principales:

- Nombre.
- Email.
- Telefono.
- Empresa.
- Direccion.
- Ciudad.
- Estado.
- Tipo de usuario.
- Contrasena, guardada como `password_hash` en MySQL.

### Reportes

El backend incluye soporte para reporte mensual:

- Total de ventas.
- Total de gastos.
- Total de alimentacion.
- Huevos buenos.
- Huevos rotos.

## Endpoints por modulo

Todos usan `POST` hacia:

```text
http://localhost/gallinas-api/index.php
```

Ejemplos:

```json
{ "modulo": "lotes", "accion": "listar" }
```

```json
{
  "modulo": "lotes",
  "accion": "crear",
  "id_estado": 1,
  "fecha_inicio": "2026-05-04",
  "cantidad": 100
}
```

```json
{ "modulo": "produccion", "accion": "tipos-huevo" }
```

```json
{ "modulo": "gastos", "accion": "categorias" }
```

```json
{ "modulo": "usuarios", "accion": "listar" }
```

## Flujo para ejecutar todo

1. Abrir XAMPP.
2. Encender Apache.
3. Encender MySQL.
4. Importar `database_mysql.sql` si la base no existe.
5. Copiar la carpeta `backend` a `C:\xampp\htdocs\gallinas-api`.
6. Ejecutar `npm run dev`.
7. Abrir `http://localhost:3000`.
8. Iniciar sesion con `admin` / `12345`.

## Verificaciones utiles

Probar backend desde PowerShell:

```powershell
Invoke-RestMethod -Uri http://localhost/gallinas-api/index.php `
  -Method POST `
  -ContentType 'application/json' `
  -Body '{"modulo":"lotes","accion":"listar"}'
```

Revisar sintaxis PHP:

```powershell
Get-ChildItem C:\xampp\htdocs\gallinas-api -Recurse -Filter *.php |
  ForEach-Object { C:\xampp\php\php.exe -l $_.FullName }
```

Compilar frontend:

```bash
npm.cmd run build
```

## Notas importantes

- El proyecto ya no usa AWS, Amazon, Cognito ni API Gateway.
- La conexion actual de MySQL usa `root` sin contrasena, que es lo comun en XAMPP local.
- Si tu MySQL tiene contrasena, cambia `$password` en `backend/config/database.php`.
- El backend esta hecho con PHP puro para que funcione facil en XAMPP.
- La base actual no incluye procedimientos almacenados.
