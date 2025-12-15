#!/bin/bash
# Script para verificar configuración de Chatify

echo "🔍 VERIFICANDO CONFIGURACIÓN DE CHATIFY..."
echo ""

# 1. Verificar Storage Link
echo "1️⃣ Verificando storage link..."
if [ -L "public/storage" ]; then
    echo "   ✅ Storage link existe"
else
    echo "   ⚠️  Storage link NO existe. Ejecutando..."
    php artisan storage:link
fi

# 2. Verificar carpeta de avatares
echo ""
echo "2️⃣ Verificando carpeta de avatares..."
if [ -d "storage/app/public/users-avatar" ]; then
    echo "   ✅ Carpeta users-avatar existe"
else
    echo "   ⚠️  Creando carpeta users-avatar..."
    mkdir -p storage/app/public/users-avatar
    chmod 775 storage/app/public/users-avatar
    echo "   ✅ Carpeta creada"
fi

# 3. Verificar archivo .env
echo ""
echo "3️⃣ Verificando configuración de Pusher en .env..."
if grep -q "BROADCAST_CONNECTION=pusher" .env; then
    echo "   ✅ BROADCAST_CONNECTION=pusher configurado"
else
    echo "   ⚠️  BROADCAST_CONNECTION no está en 'pusher'"
fi

# 4. Verificar migraciones
echo ""
echo "4️⃣ Verificando migraciones de Chatify..."
if php artisan migrate:status | grep -q "ch_messages"; then
    echo "   ✅ Tabla ch_messages migrada"
else
    echo "   ⚠️  Tabla ch_messages NO existe. Ejecuta: php artisan migrate"
fi

if php artisan migrate:status | grep -q "ch_favorites"; then
    echo "   ✅ Tabla ch_favorites migrada"
else
    echo "   ⚠️  Tabla ch_favorites NO existe. Ejecuta: php artisan migrate"
fi

# 5. Limpiar caché
echo ""
echo "5️⃣ Limpiando caché..."
php artisan config:clear > /dev/null 2>&1
php artisan cache:clear > /dev/null 2>&1
echo "   ✅ Caché limpiado"

# Resumen final
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "✨ VERIFICACIÓN COMPLETADA"
echo ""
echo "📋 INSTRUCCIONES PARA USAR CHATIFY EN TIEMPO REAL:"
echo ""
echo "   1. Abrir una terminal y ejecutar:"
echo "      php artisan queue:work"
echo ""
echo "   2. Acceder al chat en:"
echo "      http://localhost/ProyectoBaseSena/public/chatify"
echo ""
echo "   3. Para subir avatar, ir a:"
echo "      Perfil → Cambiar Avatar"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
