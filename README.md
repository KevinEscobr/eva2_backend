# Eva2 Backend

Este repositorio contiene la implementacion del backend para el proyecto Eva2, desarrollado sobre el framework Laravel de PHP.

## Tecnologias Utilizadas

- PHP 8.3
- Laravel 13.7
- MySQL 8.0
- Docker / Docker Compose
- Nginx

## Logros e Implementaciones

Se ha completado el desarrollo de un CRUD basico para la gestion de clientes. En detalle:

### 1. Modelo y Base de Datos (Migraciones)
- Se creo el modelo de base de datos para la entidad Client (archivo [client.php](file:///c:/Users/ngrok/Documents/02-%20Proyectos/eva2_backend/app/Models/client.php)).
- Se implemento la migracion para la creacion de la tabla `clients` con los siguientes atributos:
  - id (Clave primaria autoincremental)
  - rut (Cadena unica, utilizada como identificador tributario/nacional)
  - name (Nombre del cliente)
  - last_name (Apellido del cliente)
  - email (Correo electronico unico)
  - status (Estado del cliente con valor por defecto "active")
  - phone (Telefono de contacto)
  - timestamps (created_at y updated_at para el control de tiempos de creacion y modificacion)

### 2. Controlador de Clientes (ClientController)
Se desarrollo el controlador [ClientController.php](file:///c:/Users/ngrok/Documents/02-%20Proyectos/eva2_backend/app/Http/Controllers/ClientController.php) que maneja las operaciones REST basicas para los clientes:
- Listado (index): Retorna la lista completa de todos los clientes registrados en formato JSON.
- Registro (store): Valida los datos recibidos y crea un nuevo registro. Valida la obligatoriedad y la unicidad del RUT y del correo electronico.
- Detalle (show): Busca y retorna la informacion de un cliente por su ID. Retorna error 404 si no es encontrado.
- Actualizacion (update): Permite modificar los datos del cliente por ID, validando que el RUT y el correo sigan siendo unicos (excluyendo el registro actual).
- Desactivacion (destroy): En lugar de eliminar fisicamente el registro de la base de datos, realiza un borrado logico (desactivacion) actualizando el campo `status` a "inactive".

### 3. Rutas API
Se definieron los endpoints de la API REST en [api.php](file:///c:/Users/ngrok/Documents/02-%20Proyectos/eva2_backend/routes/api.php) bajo el prefijo por defecto `/api`:
- GET /api/clients - Obtener todos los clientes.
- POST /api/clients - Crear un cliente nuevo.
- GET /api/clients/{id} - Obtener el detalle de un cliente por ID.
- PUT /api/clients/{id} - Actualizar los datos de un cliente por ID.
- DELETE /api/clients/{id} - Desactivar logicamente un cliente por ID.

### 4. Entorno de Ejecucion (Dockerizacion)
Se configuro un ambiente de ejecucion contenerizado usando Docker Compose ([docker-compose.yml](file:///c:/Users/ngrok/Documents/02-%20Proyectos/eva2_backend/docker-compose.yml)) que levanta:
- Un servicio de aplicacion (app) con PHP 8.3.
- Un servicio web (web) basado en Nginx en el puerto 8080.
- Un servicio de base de datos (db) con MySQL 8.0 en el puerto local 3307, preconfigurando la base de datos `neofetch`.

---

## Pendientes y Trabajo Futuro

Quedan pendientes de implementar los siguientes aspectos para robustecer la API:

### 1. Seguridad y Autenticacion
- Las rutas del CRUD de clientes estan expuestas de manera publica en [api.php](file:///c:/Users/ngrok/Documents/02-%20Proyectos/eva2_backend/routes/api.php). Es necesario protegerlas mediante mecanismos de autenticacion (por ejemplo Laravel Sanctum, Passport o autenticacion basada en tokens JWT).

### 2. Validaciones Avanzadas
- Validacion especifica de formato de RUT chileno (con digito verificador y estructura valida). Actualmente solo se valida como texto unico y obligatorio.
- Validacion y normalizacion de numeros telefonicos.

### 3. Paginacion, Filtros y Busqueda
- El listado de clientes actual retorna todos los registros (`client::all()`), lo cual no es escalable. Se debe implementar paginacion (`paginate()`) y la posibilidad de filtrar por estado ("active", "inactive"), nombre, apellido o RUT.

### 4. Pruebas Automatizadas
- A pesar de estar configurada la suite de PHPUnit en [composer.json](file:///c:/Users/ngrok/Documents/02-%20Proyectos/eva2_backend/composer.json), no se han creado pruebas unitarias ni de integracion (Feature Tests) para verificar el correcto funcionamiento de las validaciones, retornos JSON y respuestas HTTP de la API de clientes.

### 5. Sembradores y Fabricas de Datos (Seeders y Factories)
- No se ha creado un Seeder ni una Factory para la entidad Client que permita generar datos de prueba de forma masiva para fases de desarrollo o pruebas de rendimiento.

### 6. Respuestas API Estandarizadas
- Uso de API Resources de Laravel (JsonResource) para formatear de manera estandarizada y segura las respuestas JSON que se envian a los clientes front-end, evitando exponer directamente campos de base de datos no deseados y adaptando la estructura de salida.

---

## Instrucciones para Levantar el Proyecto

### Requisitos previos
- Docker
- Docker Compose

### Pasos
1. Clonar el repositorio.
2. Copiar el archivo de variables de entorno:
   `cp .env.example .env`
3. Configurar la aplicacion levantando los contenedores:
   `docker-compose up -d`
4. Instalar las dependencias y ejecutar las migraciones dentro del contenedor:
   `docker-compose exec app composer install`
   `docker-compose exec app php artisan key:generate`
   `docker-compose exec app php artisan migrate`

La API estara disponible a traves de `http://localhost:8080/api/clients`.
