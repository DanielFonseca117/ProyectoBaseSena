/**
 * Sistema de Notificaciones del Workspace
 * ETAPA 1: Sin Broadcasting en tiempo real
 */

class WorkspaceNotifications {
    constructor() {
        this.notifications = [];
        this.unreadCount = 0;
        this.initialized = false;
    }

    async init() {
        if (this.initialized) return;
        
        await this.loadNotifications();
        this.setupUI();
        this.initialized = true;
        
        // Actualizar cada 30 segundos
        setInterval(() => this.loadNotifications(), 30000);
    }

    async loadNotifications() {
        try {
            const response = await fetch('/api/workspace/notifications', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) throw new Error('Error al cargar notificaciones');

            const data = await response.json();

            if (data.success) {
                this.notifications = data.notifications;
                this.unreadCount = data.unread_count;
                this.updateBadge();
                this.renderNotifications();
            }
        } catch (error) {
            console.error('Error cargando notificaciones:', error);
        }
    }

    setupUI() {
        const notificationBtn = document.getElementById('notificationBtn');
        const dropdown = document.getElementById('notificationsDropdown');

        if (notificationBtn) {
            notificationBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = dropdown.style.display === 'block';
                dropdown.style.display = isVisible ? 'none' : 'block';
            });
        }

        // Cerrar dropdown al hacer clic fuera
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.notification-btn') && !e.target.closest('.notifications-dropdown')) {
                if (dropdown) dropdown.style.display = 'none';
            }
        });
    }

    updateBadge() {
        const badge = document.getElementById('notificationBadge');
        if (badge) {
            badge.textContent = this.unreadCount;
            badge.style.display = this.unreadCount > 0 ? 'flex' : 'none';
        }
    }

    renderNotifications() {
        const container = document.getElementById('notificationsContent');
        if (!container) return;

        if (this.notifications.length === 0) {
            container.innerHTML = `
                <div class="empty-state" style="padding: 20px; text-align: center;">
                    <p>No tienes notificaciones</p>
                </div>
            `;
            return;
        }

        container.innerHTML = this.notifications.map(n => `
            <div class="notification-item ${n.read ? 'read' : 'unread'}" 
                 onclick="workspaceNotifications.handleNotificationClick(${n.id}, ${n.job_id}, '${n.type}')">
                <div class="notification-icon ${n.type}">
                    ${this.getIconForType(n.type)}
                </div>
                <div class="notification-content">
                    <p class="notification-message">${n.message}</p>
                    <span class="notification-time">${n.created_at}</span>
                </div>
                ${!n.read ? '<span class="unread-dot"></span>' : ''}
            </div>
        `).join('');
    }

    getIconForType(type) {
        const icons = {
            'completion_request': '✅',
            'corrections_requested': '🔄',
            'job_approved': '🎉',
            'proposal_received': '📨',
            'proposal_accepted': '✨'
        };
        return icons[type] || '🔔';
    }

    async handleNotificationClick(notificationId, jobId, type) {
        // Marcar como leída
        await this.markAsRead(notificationId);

        // Cerrar dropdown
        const dropdown = document.getElementById('notificationsDropdown');
        if (dropdown) dropdown.style.display = 'none';

        // Acción según el tipo
        if (type === 'completion_request' && typeof openJobReviewModal === 'function') {
            openJobReviewModal(jobId);
        } else if (type === 'corrections_requested') {
            // Recargar para mostrar el banner de correcciones
            location.reload();
        } else if (type === 'job_approved') {
            showNotification('¡Felicidades por completar el trabajo!', 'success');
        }
    }

    async markAsRead(notificationId) {
        try {
            const response = await fetch(`/api/workspace/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            });

            if (response.ok) {
                // Actualizar estado local
                const notification = this.notifications.find(n => n.id === notificationId);
                if (notification && !notification.read) {
                    notification.read = true;
                    this.unreadCount--;
                    this.updateBadge();
                    this.renderNotifications();
                }
            }
        } catch (error) {
            console.error('Error marcando notificación:', error);
        }
    }

    async markAllAsRead() {
        try {
            const response = await fetch('/api/workspace/notifications/read-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            });

            if (response.ok) {
                await this.loadNotifications();
            }
        } catch (error) {
            console.error('Error marcando todas como leídas:', error);
        }
    }
}

// Instancia global
const workspaceNotifications = new WorkspaceNotifications();

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => workspaceNotifications.init());
} else {
    workspaceNotifications.init();
}

// Exponer para uso global
window.workspaceNotifications = workspaceNotifications;
