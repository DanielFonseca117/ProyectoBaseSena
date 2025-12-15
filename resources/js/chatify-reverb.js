// Chatify Reverb Integration
// Este archivo reemplaza la inicialización de Pusher en code.js

// Verificar que Echo esté disponible
if (typeof window.Echo === 'undefined') {
    console.error('Laravel Echo no está cargado. Asegúrate de importar bootstrap.js');
}

// Hacer que el código de Chatify use Echo en lugar de Pusher directo
// El código de Chatify espera una variable 'pusher', así que la creamos desde Echo
window.chatifyPusher = window.Echo.connector.pusher;

// Sobrescribir la variable pusher que usa Chatify
if (typeof pusher === 'undefined') {
    var pusher = window.chatifyPusher;
}

console.log('Chatify configurado para usar Reverb via Laravel Echo');
