/**
 * WORKSPACE FREELANCER - API INTEGRATION
 * Este archivo contiene las funciones actualizadas que usan las APIs reales
 * Reemplaza las funciones correspondientes en workspacefreelancer.js
 */

// CSRF Token para Laravel
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// NO redeclarar appState - usar el que ya existe en workspacefreelancer.js
// El archivo original ya tiene appState declarado globalmente

// ============================================
// FUNCIONES DE CARGA DE DATOS
// ============================================

/**
 * Cargar trabajos disponibles para explorar
 */
async function loadExploreJobs(filters = {}) {
    console.log('🔍 Explorando trabajos disponibles...', filters);
    console.log('CSRF Token:', csrfToken);
    
    try {
        const url = new URL('/api/workspace-freelancer/jobs/explore', window.location.origin);
        
        // Agregar filtros a la URL
        if (filters.category) url.searchParams.append('category', filters.category);
        if (filters.min_budget) url.searchParams.append('min_budget', filters.min_budget);
        if (filters.max_budget) url.searchParams.append('max_budget', filters.max_budget);
        if (filters.search) url.searchParams.append('search', filters.search);
        if (filters.skills && filters.skills.length > 0) {
            filters.skills.forEach(skill => url.searchParams.append('skills[]', skill));
        }

        console.log('📡 Haciendo petición a:', url.toString());

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        console.log('📡 Respuesta del servidor:', response.status);

        if (!response.ok) {
            const errorText = await response.text();
            console.error('❌ Error en respuesta:', errorText);
            throw new Error('Error al cargar trabajos');
        }

        const data = await response.json();
        console.log('✅ Trabajos recibidos:', data);
        
        if (data.success) {
            // IMPORTANTE: actualizar appState.jobs que es lo que usa el archivo original
            // Formatear los trabajos para que coincidan con el formato esperado
            appState.jobs = data.jobs.map(job => ({
                id: job.id.toString(), // Convertir a string
                title: job.title,
                description: job.description,
                budget: parseFloat(job.budget),
                duration: job.duration,
                category: job.category,
                skills: Array.isArray(job.skills) ? job.skills : JSON.parse(job.skills || '[]'),
                postedDate: job.created_at ? job.created_at.split('T')[0] : new Date().toISOString().split('T')[0],
                status: 'available', // El archivo original espera este status
                client: job.client ? job.client.name : 'Cliente',
                clientAvatar: job.client && job.client.avatar ? `/storage/${job.client.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(job.client ? job.client.name : 'Cliente')}`,
                has_applied: job.has_applied || false
            }));
            console.log('📝 appState.jobs actualizado con', appState.jobs.length, 'trabajos');
            console.log('📝 Primer trabajo:', appState.jobs[0]);
            if (typeof renderExploreJobs === 'function') renderExploreJobs();
            return data.jobs;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error al cargar los trabajos disponibles', 'error');
    }
}

/**
 * Cargar mis propuestas enviadas
 */
async function loadMyProposals() {
    try {
        const response = await fetch('/api/workspace-freelancer/proposals', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            throw new Error('Error al cargar propuestas');
        }

        const data = await response.json();
        
        if (data.success) {
            appState.myProposals = data.proposals;
            if (typeof renderProposalsTab === 'function') renderProposalsTab();
            return data.proposals;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error al cargar tus propuestas', 'error');
    }
}

/**
 * Cargar trabajos asignados (en progreso)
 */
async function loadMyJobs() {
    console.log('💼 Cargando mis trabajos asignados...');
    
    try {
        const response = await fetch('/api/workspace-freelancer/jobs/assigned', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        console.log('📡 Respuesta mis trabajos:', response.status);

        if (!response.ok) {
            throw new Error('Error al cargar trabajos asignados');
        }

        const data = await response.json();
        console.log('✅ Trabajos asignados recibidos:', data);
        
        if (data.success) {
            // Formatear trabajos asignados y agregarlos a appState.jobs
            const formattedJobs = data.jobs.map(job => ({
                id: job.id.toString(),
                title: job.title,
                description: job.description,
                budget: parseFloat(job.budget),
                duration: job.duration,
                category: job.category,
                skills: Array.isArray(job.skills) ? job.skills : JSON.parse(job.skills || '[]'),
                postedDate: job.created_at ? job.created_at.split('T')[0] : new Date().toISOString().split('T')[0],
                status: job.status, // Mantener el status original (in-progress, pending-approval, completed)
                originalStatus: job.status, // Guardar status original
                proposalStatus: 'accepted', // Esto indica que el freelancer fue aceptado
                client: job.client ? job.client.name : 'Cliente',
                client_id: job.client_id, // ID del cliente para el chat
                clientId: job.client_id, // Alias para compatibilidad
                clientAvatar: job.client && job.client.avatar ? `/storage/${job.client.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(job.client ? job.client.name : 'Cliente')}`,
                startDate: job.started_at ? job.started_at.split('T')[0] : null,
                completionRequest: job.completion_request || null // Incluir información de correcciones
            }));
            
            // Reemplazar appState.jobs con los trabajos asignados formateados
            appState.jobs = formattedJobs;
            
            console.log('📝 Trabajos formateados:', appState.jobs);
            if (typeof renderMyJobs === 'function') renderMyJobs();
            return data.jobs;
        }
    } catch (error) {
        console.error('❌ Error:', error);
        showNotification('Error al cargar tus trabajos', 'error');
    }
}

/**
 * Cargar historial de trabajos completados
 */
async function loadJobHistory() {
    try {
        const response = await fetch('/api/workspace-freelancer/jobs/history', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            throw new Error('Error al cargar historial');
        }

        const data = await response.json();
        
        if (data.success) {
            // Formatear trabajos del historial
            appState.jobHistory = data.jobs.map(job => ({
                id: job.id.toString(),
                title: job.title,
                description: job.description,
                budget: parseFloat(job.budget),
                duration: job.duration,
                category: job.category,
                skills: Array.isArray(job.skills) ? job.skills : JSON.parse(job.skills || '[]'),
                status: 'completed',
                client: job.client ? job.client.name : 'Cliente',
                client_id: job.client_id,
                clientId: job.client_id,
                clientAvatar: job.client && job.client.avatar ? `/storage/${job.client.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(job.client ? job.client.name : 'Cliente')}`,
                startDate: job.started_at ? job.started_at.split('T')[0] : null,
                completedDate: job.completed_at ? job.completed_at.split('T')[0] : null,
                rating: job.ratings && job.ratings.length > 0 ? job.ratings[0].rating : null,
                completionRequest: job.completion_request || null
            }));
            
            if (typeof renderHistory === 'function') renderHistory();
            return appState.jobHistory;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error al cargar el historial', 'error');
    }
}

// ============================================
// FUNCIONES DE APLICACIÓN A TRABAJOS
// ============================================

/**
 * Aplicar a un trabajo
 */
async function applyToJob(jobId, proposalData) {
    console.log('📤 Enviando propuesta al trabajo:', jobId, proposalData);
    
    try {
        const response = await fetch(`/api/workspace-freelancer/jobs/${jobId}/apply`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(proposalData)
        });

        console.log('📡 Respuesta:', response.status);

        if (!response.ok) {
            const errorText = await response.text();
            console.error('❌ Error en respuesta:', errorText);
            const errorData = await response.json().catch(() => ({ message: 'Error desconocido' }));
            throw new Error(errorData.message || 'Error al enviar propuesta');
        }

        const data = await response.json();
        console.log('✅ Propuesta enviada:', data);
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Actualizar el estado del trabajo al que se aplicó
            const jobIndex = appState.jobs.findIndex(j => j.id == jobId);
            if (jobIndex !== -1) {
                appState.jobs[jobIndex].status = 'pending';
                appState.jobs[jobIndex].proposalStatus = 'pending';
                appState.jobs[jobIndex].has_applied = true;
            }
            
            // Renderizar de nuevo
            if (typeof renderExploreJobs === 'function') renderExploreJobs();
            
            return data.proposal;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al enviar la propuesta', 'error');
    }
}

/**
 * Retirar una propuesta
 */
async function withdrawProposal(proposalId) {
    if (!confirm('¿Estás seguro de que deseas retirar esta propuesta?')) {
        return;
    }

    try {
        const response = await fetch(`/api/workspace-freelancer/proposals/${proposalId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al retirar propuesta');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Recargar propuestas
            await loadMyProposals();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al retirar la propuesta', 'error');
    }
}

// ============================================
// FUNCIONES DE GESTIÓN DE TRABAJOS
// ============================================

/**
 * Marcar trabajo como completado
 */
async function completeJob(jobId) {
    if (!confirm('¿Marcar este trabajo como completado?')) {
        return;
    }

    const confirmBtn = document.getElementById('confirmCompleteJob');
    const originalText = confirmBtn ? confirmBtn.innerHTML : '';
    
    try {
        // Mostrar spinner
        if (confirmBtn) {
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<svg class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity="0.25"></circle><path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"></path></svg> Enviando...';
        }
        
        const response = await fetch(`/api/workspace-freelancer/jobs/${jobId}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ status: 'completed' })
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al completar trabajo');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Actualizar el trabajo localmente de inmediato
            const jobIndex = appState.jobs.findIndex(j => j.id === jobId);
            if (jobIndex !== -1) {
                appState.jobs[jobIndex].status = 'pending-approval';
                appState.jobs[jobIndex].originalStatus = 'pending-approval';
            }
            
            // Re-renderizar inmediatamente
            if (typeof renderMyJobs === 'function') {
                renderMyJobs();
            }
            
            // Recargar en segundo plano para sincronizar con el servidor
            loadMyJobs();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al completar el trabajo', 'error');
    } finally {
        // Restaurar botón
        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalText;
        }
    }
}

/**
 * Calificar cliente
 */
async function rateClient(jobId, rating, comment = '') {
    try {
        const response = await fetch(`/api/workspace-freelancer/jobs/${jobId}/rate`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ rating, comment })
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al calificar');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            closeRatingModal();
            await loadJobHistory();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al enviar la calificación', 'error');
    }
}

// ============================================
// FUNCIONES DE UTILIDAD
// ============================================

/**
 * Mostrar notificación
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/**
 * Cerrar modal de aplicación
 */
function closeApplyModal() {
    const modal = document.getElementById('applyModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

/**
 * Cerrar modal de calificación
 */
function closeRatingModal() {
    const modal = document.getElementById('ratingModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// ============================================
// MANEJO DE FORMULARIOS
// ============================================

/**
 * Manejar el envío del formulario de aplicación
 */
function handleApplyFormSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const jobId = form.dataset.jobId;
    
    const proposalData = {
        rate: parseFloat(formData.get('rate')),
        cover_letter: formData.get('cover_letter')
    };
    
    applyToJob(jobId, proposalData);
}

/**
 * Manejar el envío del formulario de calificación
 */
function handleRatingFormSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const jobId = form.dataset.jobId;
    
    const rating = parseInt(formData.get('rating'));
    const comment = formData.get('comment');
    
    rateClient(jobId, rating, comment);
}

/**
 * Manejar filtros de búsqueda
 */
function handleSearchFilters(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    const filters = {
        search: formData.get('search'),
        category: formData.get('category'),
        min_budget: formData.get('min_budget'),
        max_budget: formData.get('max_budget'),
        skills: formData.getAll('skills[]')
    };
    
    // Remover valores vacíos
    Object.keys(filters).forEach(key => {
        if (!filters[key] || (Array.isArray(filters[key]) && filters[key].length === 0)) {
            delete filters[key];
        }
    });
    
    loadExploreJobs(filters);
}

// ============================================
// INICIALIZACIÓN
// ============================================

/**
 * Las funciones API están disponibles globalmente.
 * La inicialización se maneja desde workspacefreelancer.js
 */
console.log('Workspace Freelancer API loaded');

// Agregar estilos para las animaciones
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
