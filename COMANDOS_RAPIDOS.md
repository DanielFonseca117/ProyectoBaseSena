# ⚡ COMANDOS RÁPIDOS - CHATIFY

## 🚀 Iniciar el Chat en Tiempo Real

```powershell
# Terminal 1 - Servidor (Apache ya corriendo)
# Terminal 2 - Queue Worker
php artisan queue:work
```

## 🔄 Reiniciar después de cambios

```powershell
# Limpiar caché
php artisan config:clear
php artisan cache:clear

# Reiniciar queue (Ctrl+C y luego):
php artisan queue:work
```

## 🧪 Probar el Sistema

### 1. Abrir dos navegadores diferentes (o incógnito):

**Navegador 1:**
```
http://localhost/ProyectoBaseSena/public/login
Email: admin@prueba.com
Pass: admin123456
```

**Navegador 2:**
```
http://localhost/ProyectoBaseSena/public/login
Email: cliente@prueba.com
Pass: cliente123456
```

### 2. En cada navegador:
1. Ir a Perfil (icono de usuario arriba derecha)
2. Subir un avatar diferente
3. Ir a Chat (menú lateral)
4. Buscar al otro usuario
5. Enviar mensajes

### 3. Verificar tiempo real:
- Los mensajes deben aparecer automáticamente
- El avatar debe coincidir en chat y perfil

## 📸 Probar Upload de Avatar

```powershell
# 1. Login como cualquier usuario
# 2. Ir a: Perfil → Cambiar Avatar
# 3. Seleccionar imagen (máx 2MB)
# 4. Ver preview instantáneo
# 5. Guardar
# 6. Verificar en /chatify que el avatar cambió
```

## 🔍 Verificación Automática

```powershell
# Ejecutar script de verificación
.\verificar-chatify.ps1
```

## 📊 Monitorear Queue

```powershell
# Ver trabajos en cola
php artisan queue:work --verbose

# Ver trabajos fallidos
php artisan queue:failed
```

## 🗄️ Base de Datos

### Ver mensajes en BD:
```sql
-- En phpMyAdmin o MySQL:
SELECT * FROM ch_messages ORDER BY created_at DESC LIMIT 10;
```

### Ver avatares de usuarios:
```sql
SELECT id, name, email, avatar FROM users;
```

## 🐛 Debug Común

### Si los mensajes no llegan en tiempo real:
```powershell
# 1. Verificar .env
Get-Content .env | Select-String "BROADCAST"
# Debe ser: BROADCAST_CONNECTION=pusher

# 2. Verificar queue
php artisan queue:work --verbose

# 3. Verificar Pusher
# En .env verificar: PUSHER_APP_ID, PUSHER_APP_KEY, etc.
```

### Si el avatar no se guarda:
```powershell
# 1. Verificar permisos
Test-Path "storage\app\public\users-avatar"

# 2. Verificar storage link
Test-Path "public\storage"

# 3. Recrear si es necesario
php artisan storage:link --force
```

## 📝 Logs

```powershell
# Ver últimas líneas del log
Get-Content storage\logs\laravel.log -Tail 50

# Ver errores en tiempo real
Get-Content storage\logs\laravel.log -Wait -Tail 20
```

## 🎨 Personalizar Chatify

### Cambiar colores:
```
public/css/chatify/style.css
```

### Cambiar vistas:
```
resources/views/vendor/Chatify/pages/app.blade.php
```

## ⚙️ Configuración Pusher

Si necesitas cambiar credenciales:
```powershell
# Editar .env
notepad .env

# Buscar:
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_APP_CLUSTER=

# Después de cambiar:
php artisan config:clear
```

## 🔄 Resetear Chat (Testing)

```powershell
# Eliminar todos los mensajes
php artisan tinker
# Luego:
ChMessage::truncate();
ChFavorite::truncate();
exit
```

## 📦 Backup de Avatares

```powershell
# Crear backup
Copy-Item -Path "storage\app\public\users-avatar" -Destination "storage\app\public\users-avatar-backup" -Recurse

# Restaurar backup
Copy-Item -Path "storage\app\public\users-avatar-backup\*" -Destination "storage\app\public\users-avatar" -Recurse -Force
```

## 🎯 Testing Checklist

- [ ] Login con admin@prueba.com
- [ ] Subir avatar desde perfil
- [ ] Verificar preview funciona
- [ ] Guardar y verificar en perfil
- [ ] Ir a /chatify
- [ ] Verificar avatar en chat
- [ ] Login con cliente@prueba.com en otro navegador
- [ ] Subir avatar diferente
- [ ] Buscar al admin en chat
- [ ] Enviar mensaje
- [ ] Verificar que llega en tiempo real
- [ ] Adjuntar imagen
- [ ] Marcar como favorito
- [ ] Verificar estado activo/inactivo

## 🚨 Emergencia - Resetear Todo

```powershell
# Si algo sale mal:
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan storage:link --force

# Reiniciar queue
# Ctrl+C en la terminal de queue:work, luego:
php artisan queue:work
```

## 📞 Ayuda Rápida

- 📖 Documentación completa: `CHATIFY_MEJORAS.md`
- 📋 Resumen: `RESUMEN_IMPLEMENTACION.md`
- 🔍 Script verificación: `.\verificar-chatify.ps1`

---

**Tip:** Mantén este archivo abierto mientras trabajas con Chatify 💡
