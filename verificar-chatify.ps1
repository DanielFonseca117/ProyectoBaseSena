# Script de verificación de Chatify para Windows PowerShell
# Ejecutar con: .\verificar-chatify.ps1

Write-Host "🔍 VERIFICANDO CONFIGURACIÓN DE CHATIFY..." -ForegroundColor Cyan
Write-Host ""

# 1. Verificar Storage Link
Write-Host "1️⃣ Verificando storage link..." -ForegroundColor Yellow
if (Test-Path "public\storage") {
    Write-Host "   ✅ Storage link existe" -ForegroundColor Green
} else {
    Write-Host "   ⚠️  Storage link NO existe. Ejecutando..." -ForegroundColor Yellow
    php artisan storage:link
}

# 2. Verificar carpeta de avatares
Write-Host ""
Write-Host "2️⃣ Verificando carpeta de avatares..." -ForegroundColor Yellow
if (Test-Path "storage\app\public\users-avatar") {
    Write-Host "   ✅ Carpeta users-avatar existe" -ForegroundColor Green
} else {
    Write-Host "   ⚠️  Creando carpeta users-avatar..." -ForegroundColor Yellow
    New-Item -ItemType Directory -Force -Path "storage\app\public\users-avatar" | Out-Null
    Write-Host "   ✅ Carpeta creada" -ForegroundColor Green
}

# 3. Verificar archivo .env
Write-Host ""
Write-Host "3️⃣ Verificando configuración de Pusher en .env..." -ForegroundColor Yellow
$envContent = Get-Content ".env" -Raw
if ($envContent -match "BROADCAST_CONNECTION=pusher") {
    Write-Host "   ✅ BROADCAST_CONNECTION=pusher configurado" -ForegroundColor Green
} else {
    Write-Host "   ⚠️  BROADCAST_CONNECTION no está en 'pusher'" -ForegroundColor Red
}

# 4. Verificar tablas de BD
Write-Host ""
Write-Host "4️⃣ Verificando migraciones de Chatify..." -ForegroundColor Yellow
$migrateStatus = php artisan migrate:status
if ($migrateStatus -match "ch_messages") {
    Write-Host "   ✅ Tabla ch_messages migrada" -ForegroundColor Green
} else {
    Write-Host "   ⚠️  Tabla ch_messages NO existe. Ejecuta: php artisan migrate" -ForegroundColor Red
}

if ($migrateStatus -match "ch_favorites") {
    Write-Host "   ✅ Tabla ch_favorites migrada" -ForegroundColor Green
} else {
    Write-Host "   ⚠️  Tabla ch_favorites NO existe. Ejecuta: php artisan migrate" -ForegroundColor Red
}

# 5. Limpiar caché
Write-Host ""
Write-Host "5️⃣ Limpiando caché..." -ForegroundColor Yellow
php artisan config:clear | Out-Null
php artisan cache:clear | Out-Null
Write-Host "   ✅ Caché limpiado" -ForegroundColor Green

# Resumen final
Write-Host ""
Write-Host "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Cyan
Write-Host "✨ VERIFICACIÓN COMPLETADA" -ForegroundColor Green
Write-Host ""
Write-Host "📋 INSTRUCCIONES PARA USAR CHATIFY EN TIEMPO REAL:" -ForegroundColor White
Write-Host ""
Write-Host "   1. Abrir una terminal NUEVA y ejecutar:" -ForegroundColor White
Write-Host "      php artisan queue:work" -ForegroundColor Yellow
Write-Host ""
Write-Host "   2. Acceder al chat en:" -ForegroundColor White
Write-Host "      http://localhost/ProyectoBaseSena/public/chatify" -ForegroundColor Yellow
Write-Host ""
Write-Host "   3. Para subir avatar, ir a:" -ForegroundColor White
Write-Host "      Perfil → Botón 'Cambiar Avatar'" -ForegroundColor Yellow
Write-Host ""
Write-Host "   4. Usuarios de prueba:" -ForegroundColor White
Write-Host "      - Admin: admin@prueba.com / admin123456" -ForegroundColor Cyan
Write-Host "      - Cliente: cliente@prueba.com / cliente123456" -ForegroundColor Cyan
Write-Host "      - Dual: dual@prueba.com / dual123456" -ForegroundColor Cyan
Write-Host ""
Write-Host "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Cyan
Write-Host ""
Write-Host "💡 TIP: Para detener queue:work usa Ctrl+C" -ForegroundColor Magenta
Write-Host ""
