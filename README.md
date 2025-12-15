<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

# 🚀 Freeland Platform

## Plataforma de Red Social y Marketplace para Freelancers

### 📋 Sobre el Proyecto

**Freeland** es una aplicación web desarrollada con Laravel 12 que combina:
- 🌐 Red social profesional para freelancers
- 💬 Sistema de mensajería en tiempo real (Chatify)
- 🛒 Marketplace con gestión de productos y pedidos
- 👥 Sistema de roles y permisos (Admin, Cliente, Freelancer)
- 📝 Publicaciones con texto e imágenes
- 🔍 Búsqueda de usuarios y contenido

### ✨ Características Principales

#### 💬 Chat en Tiempo Real (Chatify)
- Mensajería instantánea entre usuarios
- Adjuntos de archivos e imágenes
- Sistema de favoritos
- Indicadores de estado activo/inactivo
- Notificaciones de mensajes no leídos
- **✅ RECIENTEMENTE MEJORADO** - Ver [CHATIFY_MEJORAS.md](CHATIFY_MEJORAS.md)

#### 👤 Sistema de Perfiles
- Avatar personalizable sincronizado con chat
- Edición de información personal
- Estados de disponibilidad
- Gestión de contraseña

#### 🛡️ Roles y Permisos
- **Admin:** Control total del sistema
- **Cliente:** Puede contratar servicios
- **Freelancer:** Ofrece servicios
- Multi-rol disponible

### 🔧 Tecnologías

- **Backend:** Laravel 12.x, PHP 8.2+
- **Base de Datos:** MySQL
- **Chat:** Chatify 1.6 + Pusher
- **Autenticación:** Laravel Auth + Spatie Permissions
- **Frontend:** Blade Templates, JavaScript, CSS

### 📦 Instalación

```bash
# Clonar repositorio
git clone [url-repo]

# Instalar dependencias
composer install
npm install

# Configurar .env
cp .env.example .env
php artisan key:generate

# Migrar base de datos
php artisan migrate --seed

# Crear link de storage
php artisan storage:link

# Para usar chat en tiempo real
php artisan queue:work
```

### 👥 Usuarios de Prueba

| Email | Password | Rol |
|-------|----------|-----|
| admin@prueba.com | admin123456 | Admin |
| cliente@prueba.com | cliente123456 | Cliente |
| dual@prueba.com | dual123456 | Cliente + Freelancer |

### 📚 Documentación

- 📖 [Mejoras de Chatify](CHATIFY_MEJORAS.md) - Documentación completa del sistema de chat
- 📋 [Resumen de Implementación](RESUMEN_IMPLEMENTACION.md) - Cambios recientes
- ⚡ [Comandos Rápidos](COMANDOS_RAPIDOS.md) - Guía de comandos útiles
- 🎨 [Estado del Sistema](chatify-status.html) - Vista visual del estado

### 🚀 Inicio Rápido

1. **Ejecutar servidor:**
   ```bash
   php artisan serve
   ```

2. **Ejecutar queue (para chat en tiempo real):**
   ```bash
   php artisan queue:work
   ```

3. **Acceder:**
   - Aplicación: `http://localhost:8000`
   - Chat: `http://localhost:8000/chatify`

### 🔍 Verificar Configuración

```powershell
# Ejecutar script de verificación
.\verificar-chatify.ps1
```

### 📂 Estructura del Proyecto

```
app/
├── Models/          # User, ChMessage, ChFavorite, Producto, Pedido, Post
├── Http/
│   ├── Controllers/ # Lógica de negocio
│   └── Requests/    # Validaciones
resources/
├── views/
│   ├── autenticacion/   # Login, registro, perfil
│   ├── home/            # Vistas del feed social
│   ├── vendor/Chatify/  # Vistas del chat
│   └── plantilla/       # Admin panel
```

### 🎯 Características Implementadas

- ✅ Autenticación completa (login, registro, recuperar contraseña)
- ✅ Sistema de roles y permisos
- ✅ CRUD de usuarios, productos, roles
- ✅ Gestión de pedidos con estados
- ✅ Carrito de compras
- ✅ Feed social con publicaciones
- ✅ Búsqueda de usuarios y contenido
- ✅ Chat en tiempo real mejorado
- ✅ Sistema de avatares sincronizado
- ✅ Workspace para clientes y freelancers

### 🐛 Troubleshooting

Ver [COMANDOS_RAPIDOS.md](COMANDOS_RAPIDOS.md) para soluciones a problemas comunes.

### 📝 Última Actualización

**Fecha:** 14 de Diciembre, 2025
**Versión:** 1.0.0
**Estado:** ✅ Producción Ready

---

**Desarrollado con ❤️ para SENA**
