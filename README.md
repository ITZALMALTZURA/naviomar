## 📝 Sistema de Tickets – Laravel 12

Este proyecto es un sistema de gestión de tickets, construido con Laravel 12, que incluye:

CRUD completo de Tickets (Crear, Leer, Actualizar, Eliminar)

Interfaz web en Blade + Bootstrap 5

API REST autenticada con JWT

Uso de AJAX para crear, editar y eliminar tickets sin recargar la página

SweetAlert2 para notificaciones

Arquitectura clara y escalable

## 🚀 Tecnologías utilizadas
Tecnología	Descripción
Laravel 12	Framework backend PHP
Blade	Motor de plantillas
Bootstrap 5	Framework CSS para la UI
jQuery + AJAX	Manejo dinámico de datos desde la vista
SweetAlert2	Alertas estilizadas
JWT Auth	Autenticación para API
MySQL	Motor de base de datos
## 📂 Estructura del proyecto
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   └── AuthController.php
│   │       └── TicketsWebController.php
│   └── Requests/
├── Models/
│   └── Ticket.php

resources/
└── views/
        └── tickets.blade.php

routes/
├── api.php
└── web.php

## ⚙️ Requisitos previos

Antes de instalar:

PHP 8.2 o superior

Composer

MySQL

Extensión OpenSSL habilitada

## 📥 Instalación
1️⃣ Clonar repositorio
git clone https://github.com/ITZALMALTZURA/naviomar.git
cd naviomar

2️⃣ Configurar archivo .env
cp .env.example .env


Editar:

DB_DATABASE=naviomar
DB_USERNAME=root
DB_PASSWORD=

3️⃣ Instalar dependencias
composer install

4️⃣ Generar APP_KEY
php artisan key:generate

5️⃣ Migrar base de datos
php artisan migrate

🔐 Configuración de JWTAuth
1️⃣ Instalar JWTAuth
composer require tymon/jwt-auth

2️⃣ Publicar configuración
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"

3️⃣ Generar clave JWT
php artisan jwt:secret

🖥️ Interfaz Web
Ruta principal para gestionar tickets:
/tickets


Incluye:

Crear tickets (modal)

Actualizar tickets (modal)

Eliminar tickets (AJAX)

Listado dinámico con Bootstrap

## 🌐 Rutas Web (Blade)
Ruta	Método	Acción
/vista_Tickets	GET	Mostrar listado
/nuevo_tickets	POST	Crear ticket
/vista_actualizar_tickets/{id}	GET	Obtener ticket vía AJAX
/actualizar_tickets	POST	Editar ticket
/eliminar_tickets/{id}	POST	Eliminar ticket


## 🔐 API REST con JWT
🔸 Crear usuario admin desde tinker

Ejecutar:

php artisan tinker


Luego:

App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('123456'),
]);


Credenciales para login:

email: admin@example.com
password: 123456

## 🎯 Endpoints API Tickets
Método	Ruta	Descripción
GET	/api/tickets	Listar tickets
POST	/api/tickets	Crear ticket
GET	/api/tickets/{id}	Ver ticket
PUT	/api/tickets/{id}	Actualizar ticket
DELETE	/api/tickets/{id}	Eliminar ticket

Todos requieren Bearer Token obtenido desde /api/login.

## 🧪 Pruebas con Postman

En el repositorio se incluye:

Naviomar.postman_collection.json


Variables necesarias:

base_url = http://localhost:8000
token_api = (se autocompleta con login)


Si el token no se autoregistra, agregar en la pestaña Tests de la ruta /api/login:

var res = pm.response.json();
pm.globals.set('token_api', res.token);

## 📄 Licencia

Este proyecto está bajo la licencia MIT.