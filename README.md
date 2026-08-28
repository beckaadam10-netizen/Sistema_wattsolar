# WattSolar — Sistema de Gestión Solar

Sistema de información para empresas de instalación solar fotovoltaica.  
Desarrollado con Laravel 11, MySQL y diseño propio (sin Filament).

---

## Requisitos previos

- PHP 8.2 o superior
- Composer
- MySQL 8 o MariaDB 10.6+
- Node.js (opcional, solo si se quiere compilar assets)

---

## Instalación paso a paso

### 1. Descomprimir y abrir en VS Code

Descomprime `wattsolar-mvc.zip` y abre la carpeta resultante en VS Code.

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Configurar el archivo de entorno

```bash
cp .env.example .env
```

Edita `.env` y configura tu base de datos:

```env
DB_DATABASE=wattsolar
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 4. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos

En tu cliente MySQL (phpMyAdmin, DBeaver, o terminal):

```sql
CREATE DATABASE wattsolar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Ejecutar migraciones y datos de ejemplo

```bash
php artisan migrate --seed
```

Esto crea todas las tablas y carga datos de ejemplo (10 clientes, 6 ingenieros, 8 contratos).

### 7. Crear enlace de almacenamiento

```bash
php artisan storage:link
```

Permite servir los documentos subidos desde `public/storage/`.

### 8. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

Abre en el navegador: **http://localhost:8000**

---

## Estructura del proyecto

```
wattsolar-mvc/
├── app/
│   ├── Http/Controllers/     # DashboardController, ContratoController, etc.
│   ├── Models/               # Cliente, Contrato, Ingeniero, Documento, etc.
│   └── Providers/
├── config/
├── database/
│   ├── migrations/           # Estructura de tablas
│   └── seeders/              # Datos de ejemplo
├── public/
│   ├── css/wattsolar.css     # Diseño completo del sistema
│   └── js/wattsolar.js       # Interacción JS básica
├── resources/views/
│   ├── layouts/app.blade.php # Layout principal con sidebar
│   ├── dashboard/
│   ├── contratos/
│   ├── clientes/
│   ├── ingenieros/
│   ├── documentos/
│   └── reportes/
└── routes/web.php
```

---

## Módulos del sistema

| Módulo | Descripción |
|--------|-------------|
| **Dashboard** | KPIs, estado de contratos, carga de ingenieros, actividad reciente |
| **Contratos** | CRUD completo con ítems de equipos, numeración automática (WS-YYYY-NNNN) |
| **Clientes** | Personas naturales y empresas, historial de contratos |
| **Ingenieros** | Equipo técnico con carga de trabajo visible |
| **Documentos** | Subida de archivos (PDF, imágenes, etc.) vinculados a contratos |
| **Reportes** | Filtros avanzados y exportación a CSV (contratos y clientes) |

---

## Moneda

El sistema usa **Bolivianos (Bs)**, formato boliviano para todos los valores.

---

## Notas de desarrollo

- Sin Filament, sin Bootstrap, sin librerías externas de UI
- CSS propio en `public/css/wattsolar.css` (paleta navy/solar/azul)
- Formularios Blade con validación Laravel
- Historial de actividad automático en contratos, clientes e ingenieros
