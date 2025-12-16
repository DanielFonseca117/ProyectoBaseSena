// Estado de la aplicación (cargar desde el servidor si existe)
const appState = {
    notifications: {
        email: window.APP_USER_SETTINGS ? !!window.APP_USER_SETTINGS.email_notifications : true,
        push: window.APP_USER_SETTINGS ? !!window.APP_USER_SETTINGS.push_notifications : false,
        marketing: window.APP_USER_SETTINGS ? !!window.APP_USER_SETTINGS.marketing_notifications : false
    },
    privacy: {
        profile: window.APP_USER_SETTINGS ? !!window.APP_USER_SETTINGS.profile_visible : true,
        activity: window.APP_USER_SETTINGS ? !!window.APP_USER_SETTINGS.show_activity : true,
        messages: window.APP_USER_SETTINGS ? !!window.APP_USER_SETTINGS.allow_messages : true
    },
    language: window.APP_USER_SETTINGS ? (window.APP_USER_SETTINGS.language || 'es') : 'es'
};

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : null;

async function saveSettings(payload) {
    try {
        const res = await fetch('/perfil/settings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify(payload)
        });
        if (!res.ok) {
            const data = await res.json().catch(() => ({}));
            throw new Error(data.message || 'Error');
        }
        return await res.json();
    } catch (err) {
        throw err;
    }
}

// Funciones de diálogo
function openDialog(dialogId) {
    const dialog = document.getElementById(dialogId);
    if (dialog) {
        dialog.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeDialog(dialogId) {
    const dialog = document.getElementById(dialogId);
    if (dialog) {
        dialog.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Funciones específicas de diálogo
function openPasswordDialog() {
    openDialog('password-dialog');
}


function openLogoutDialog() {
    openDialog('logout-dialog');
}

function openTermsDialog() {
    openDialog('terms-dialog');
}

function openPrivacyDialog() {
    openDialog('privacy-policy-dialog');
}

function openDeleteDialog() {
    document.getElementById('confirm-delete').value = '';
    document.getElementById('confirm-delete-btn').disabled = true;
    openDialog('delete-dialog');
}

function closeEmailDialog() {
    closeDialog('email-dialog');
    // Resetear el estado del diálogo
    setTimeout(() => {
        document.getElementById('email-form-content').style.display = 'block';
        document.getElementById('email-success-content').style.display = 'none';
        document.getElementById('new-email').value = '';
    }, 300);
}

function closeDeleteDialog() {
    closeDialog('delete-dialog');
    document.getElementById('confirm-delete').value = '';
}

// Handlers de formularios
async function handlePasswordChange(event) {
    event.preventDefault();
    const currentPassword = document.getElementById('current-password').value;
    const newPassword = document.getElementById('new-password').value;
    const confirmPassword = document.getElementById('confirm-password').value;

    if (newPassword !== confirmPassword) {
        showToast('Las contraseñas no coinciden', 'error');
        return;
    }

    try {
        const payload = {
            current_password: currentPassword,
            password: newPassword,
            password_confirmation: confirmPassword,
            logout_all: true
        };

        const res = await fetch('/perfil/password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (!res.ok) {
            showToast(data.message || 'Error al cambiar la contraseña', 'error');
            return;
        }

        closeDialog('password-dialog');
        showToast('Contraseña actualizada correctamente', 'success');
        event.target.reset();

        // Si el servidor indica que el usuario debe cerrar sesión ahora, redirigir al login
        if (data.logout_now) {
            // Darle al usuario un momento para leer el toast
            setTimeout(() => {
                window.location.href = '/login';
            }, 1000);
            return;
        }

    } catch (err) {
        showToast('Error al cambiar la contraseña', 'error');
        console.error(err);
    }
}


async function handleLogoutAll() {
    const pwdEl = document.getElementById('logout-password');
    const password = pwdEl ? pwdEl.value : null;

    if (!password) {
        showToast('Ingresa tu contraseña para confirmar', 'error');
        return;
    }

    try {
        const res = await fetch('/perfil/logout-all', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ current_password: password })
        });

        const data = await res.json().catch(() => ({}));

        if (!res.ok) {
            showToast(data.message || 'No se pudo cerrar las sesiones', 'error');
            return;
        }

        closeDialog('logout-dialog');
        showToast(data.message || 'Sesiones en otros dispositivos cerradas', 'success');
        // limpiar campo
        if (pwdEl) pwdEl.value = '';

    } catch (err) {
        showToast('Error al procesar la solicitud', 'error');
        console.error(err);
    }
}

async function handleDeleteAccount() {
    const confirmText = document.getElementById('confirm-delete').value;
    
    if (confirmText !== 'ELIMINAR') {
        showToast('Escribe ELIMINAR para confirmar', 'error');
        return;
    }

    try {
        const res = await fetch('/perfil', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ confirm: confirmText })
        });

        const data = await res.json().catch(() => ({}));

        if (!res.ok) {
            showToast(data.message || 'No se pudo eliminar la cuenta', 'error');
            return;
        }

        closeDialog('delete-dialog');
        showToast(data.message || 'Cuenta eliminada correctamente', 'success');
        document.getElementById('confirm-delete').value = '';

        // Si el servidor indica cerrar sesión, redirigir al home
        if (data.logout_now) {
            setTimeout(() => window.location.href = '/', 800);
        }

    } catch (err) {
        showToast('Error al eliminar la cuenta', 'error');
        console.error(err);
    }
}

// Toggles
function toggleNotification(type, checkbox) {
    const value = checkbox.checked;
    // Update local state
    if (type === 'email_notifications') appState.notifications.email = value;
    if (type === 'push_notifications') appState.notifications.push = value;
    if (type === 'marketing_notifications') appState.notifications.marketing = value;

    // Persist change
    saveSettings({ [type]: value })
        .then(() => showToast('Preferencia de notificación actualizada', 'success'))
        .catch(err => {
            // revert checkbox
            checkbox.checked = !value;
            showToast('No se pudo actualizar la preferencia', 'error');
            console.error(err);
        });
}

function togglePrivacy(type, checkbox) {
    const value = checkbox.checked;
    // Map type names
    if (type === 'profile_visible') appState.privacy.profile = value;
    if (type === 'show_activity') appState.privacy.activity = value;
    if (type === 'allow_messages') appState.privacy.messages = value;

    saveSettings({ [type]: value })
        .then(() => showToast('Configuración de privacidad actualizada', 'success'))
        .catch(err => {
            checkbox.checked = !value;
            showToast('No se pudo actualizar la configuración', 'error');
            console.error(err);
        });
}

function changeLanguage(select) {
    const value = select.value;
    appState.language = value;
    saveSettings({ language: value })
        .then(() => {
            showToast('Idioma actualizado correctamente', 'success');
            // Recargar para aplicar el locale en el servidor
            setTimeout(() => window.location.reload(), 700);
        })
        .catch(err => {
            // revert select
            select.value = appState.language;
            showToast('No se pudo actualizar el idioma', 'error');
            console.error(err);
        });
}

// Validación del campo de confirmación de eliminación
document.addEventListener('DOMContentLoaded', function() {
    const confirmDeleteInput = document.getElementById('confirm-delete');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    
    if (confirmDeleteInput && confirmDeleteBtn) {
        confirmDeleteInput.addEventListener('input', function() {
            confirmDeleteBtn.disabled = this.value !== 'ELIMINAR';
        });
    }

    // Inicializar UI con settings del servidor si existen
    if (window.APP_USER_SETTINGS) {
        const s = window.APP_USER_SETTINGS;
        const elEmail = document.getElementById('email-notifications');
        const elPush = document.getElementById('push-notifications');
        const elMarketing = document.getElementById('marketing-notifications');
        const elProfile = document.getElementById('profile-visible');
        const elActivity = document.getElementById('show-activity');
        const elMessages = document.getElementById('allow-messages');
        const elLang = document.getElementById('language-select');

        if (elEmail) elEmail.checked = !!s.email_notifications;
        if (elPush) elPush.checked = !!s.push_notifications;
        if (elMarketing) elMarketing.checked = !!s.marketing_notifications;
        if (elProfile) elProfile.checked = !!s.profile_visible;
        if (elActivity) elActivity.checked = !!s.show_activity;
        if (elMessages) elMessages.checked = !!s.allow_messages;
        if (elLang) elLang.value = s.language || 'es';
    }

    // Cerrar diálogos con la tecla Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const activeDialogs = document.querySelectorAll('.dialog-overlay.active');
            activeDialogs.forEach(dialog => {
                dialog.classList.remove('active');
            });
            document.body.style.overflow = 'auto';
        }
    });
});

// Sistema de Toast
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    icon.setAttribute('class', 'toast-icon');
    icon.setAttribute('fill', 'none');
    icon.setAttribute('stroke', 'currentColor');
    icon.setAttribute('viewBox', '0 0 24 24');
    
    if (type === 'success') {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('stroke-width', '2');
        path.setAttribute('d', 'M5 13l4 4L19 7');
        icon.appendChild(path);
    } else {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('stroke-width', '2');
        path.setAttribute('d', 'M6 18L18 6M6 6l12 12');
        icon.appendChild(path);
    }
    
    const messageSpan = document.createElement('span');
    messageSpan.className = 'toast-message';
    messageSpan.textContent = message;
    
    toast.appendChild(icon);
    toast.appendChild(messageSpan);
    container.appendChild(toast);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        toast.classList.add('fade-out');
        setTimeout(() => {
            container.removeChild(toast);
        }, 300);
    }, 3000);
}

// Prevenir scroll del body cuando un diálogo está abierto
document.querySelectorAll('.dialog').forEach(dialog => {
    dialog.addEventListener('wheel', function(e) {
        e.stopPropagation();
    });
});
