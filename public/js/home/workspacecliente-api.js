/**
 * WORKSPACE CLIENTE - API INTEGRATION
 * Este archivo contiene las funciones actualizadas que usan las APIs reales
 * Reemplaza las funciones correspondientes en workspacecliente.js
 */

// CSRF Token para Laravel
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// NO redeclarar appState - usar el que ya existe en workspacecliente.js
// El archivo original ya tiene appState declarado globalmente

// ============================================
// FUNCIONES DE CARGA DE DATOS
// ============================================

/**
 * Cargar todos los trabajos del cliente
 */
async function loadJobs() {
    console.log('🔄 Cargando trabajos desde API...');
    console.log('CSRF Token:', csrfToken);
    
    try {
        const response = await fetch('/api/workspace-cliente/jobs', {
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
        console.log('✅ Datos recibidos:', data);
        
        if (data.success) {
            // Formatear trabajos para que coincidan con el formato esperado
            appState.jobs = data.jobs.map(job => ({
                id: job.id.toString(),
                title: job.title,
                description: job.description,
                budget: parseFloat(job.budget),
                duration: job.duration,
                category: job.category,
                skills: Array.isArray(job.skills) ? job.skills : JSON.parse(job.skills || '[]'),
                postedDate: job.created_at ? job.created_at.split('T')[0] : new Date().toISOString().split('T')[0],
                status: job.status,
                pending_proposals_count: job.pending_proposals_count || 0,
                // Para trabajos en progreso o completados
                assignedFreelancer: job.assigned_freelancer ? {
                    id: job.assigned_freelancer.id,
                    name: job.assigned_freelancer.name,
                    avatar: job.assigned_freelancer.avatar ? `/storage/${job.assigned_freelancer.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(job.assigned_freelancer.name)}`
                } : null,
                assigned_freelancer_id: job.assigned_freelancer_id,
                startDate: job.started_at ? job.started_at.split('T')[0] : null,
                completedDate: job.completed_at ? job.completed_at.split('T')[0] : null,
                completionRequest: job.completion_request || null
            }));
            
            console.log('📝 Trabajos formateados:', appState.jobs);
            renderMyJobs(); // Función que ya existe en el archivo original
            return data.jobs;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error al cargar los trabajos', 'error');
    }
}

/**
 * Cargar historial de trabajos completados
 */
async function loadJobHistory() {
    console.log('📚 Cargando historial de trabajos completados...');
    
    try {
        const response = await fetch('/api/workspace-cliente/jobs/history', {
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
        console.log('✅ Historial recibido:', data);
        
        if (data.success && typeof renderCompletedJobs === 'function') {
            // Formatear trabajos completados
            const formattedJobs = data.jobs.map(job => ({
                id: job.id.toString(),
                title: job.title,
                description: job.description,
                budget: parseFloat(job.budget),
                category: job.category,
                skills: Array.isArray(job.skills) ? job.skills : JSON.parse(job.skills || '[]'),
                completedDate: job.completed_at ? job.completed_at.split('T')[0] : null,
                assignedFreelancer: job.assigned_freelancer ? {
                    id: job.assigned_freelancer.id,
                    name: job.assigned_freelancer.name,
                    avatar: job.assigned_freelancer.avatar ? `/storage/${job.assigned_freelancer.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(job.assigned_freelancer.name)}`
                } : null,
                rating: job.ratings && job.ratings.length > 0 ? job.ratings[0] : null
            }));
            
            return formattedJobs;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error al cargar el historial', 'error');
    }
}

/**
 * Cargar propuestas de un trabajo específico
 */
async function loadProposals(jobId) {
    console.log('📥 Cargando propuestas del trabajo:', jobId);
    
    try {
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}/proposals`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        console.log('📡 Respuesta propuestas:', response.status);

        if (!response.ok) {
            throw new Error('Error al cargar propuestas');
        }

        const data = await response.json();
        console.log('✅ Propuestas recibidas:', data);
        
        if (data.success) {
            // Formatear propuestas para que coincidan con el formato esperado
            const formattedProposals = data.proposals.map(proposal => ({
                id: proposal.id.toString(),
                jobId: proposal.job_id.toString(),
                freelancer: {
                    id: proposal.freelancer.id,
                    name: proposal.freelancer.name,
                    avatar: proposal.freelancer.avatar ? `/storage/${proposal.freelancer.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(proposal.freelancer.name)}`,
                    rating: proposal.freelancer.ratings_received ? (proposal.freelancer.ratings_received.reduce((acc, r) => acc + r.rating, 0) / proposal.freelancer.ratings_received.length || 0).toFixed(1) : '5.0',
                    completedJobs: proposal.freelancer.assigned_jobs ? proposal.freelancer.assigned_jobs.filter(j => j.status === 'completed').length : 0
                },
                rate: parseFloat(proposal.rate),
                coverLetter: proposal.cover_letter,
                submittedDate: proposal.created_at,
                status: proposal.status
            }));
            
            console.log('📝 Propuestas formateadas:', formattedProposals);
            return formattedProposals.filter(p => p.status === 'pending');
        }
    } catch (error) {
        console.error('❌ Error:', error);
        showNotification('Error al cargar las propuestas', 'error');
        return [];
    }
}

// ============================================
// FUNCIONES DE CREACIÓN Y EDICIÓN
// ============================================

/**
 * Crear un nuevo trabajo
 */
async function createJob(jobData) {
    console.log('📤 Enviando nuevo trabajo:', jobData);
    console.log('CSRF Token:', csrfToken);
    
    try {
        const response = await fetch('/api/workspace-cliente/jobs', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(jobData)
        });

        console.log('📡 Respuesta crear trabajo:', response.status);

        if (!response.ok) {
            const errorText = await response.text();
            console.error('❌ Error al crear:', errorText);
            const errorData = await response.json().catch(() => ({ message: 'Error desconocido' }));
            throw new Error(errorData.message || 'Error al crear trabajo');
        }

        const data = await response.json();
        console.log('✅ Trabajo creado:', data);
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Agregar el nuevo trabajo al estado
            appState.jobs.unshift(data.job);
            
            // Renderizar la lista actualizada
            renderMyJobs();
            
            // Cerrar el modal
            const modal = document.getElementById('jobModal');
            if (modal) modal.classList.remove('active');
            
            return data.job;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al crear el trabajo', 'error');
    }
}

/**
 * Actualizar un trabajo existente
 */
async function updateJob(jobId, jobData) {
    try {
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(jobData)
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al actualizar trabajo');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Actualizar el trabajo en el estado
            const index = appState.jobs.findIndex(j => j.id === jobId);
            if (index !== -1) {
                appState.jobs[index] = data.job;
            }
            
            renderMyJobs();
            return data.job;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al actualizar el trabajo', 'error');
    }
}

/**
 * Eliminar un trabajo
 */
async function deleteJob(jobId) {
    if (!confirm('¿Estás seguro de que deseas eliminar este trabajo?')) {
        return;
    }

    try {
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al eliminar trabajo');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Eliminar del estado
            appState.jobs = appState.jobs.filter(j => j.id !== jobId);
            
            renderMyJobs();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al eliminar el trabajo', 'error');
    }
}

// ============================================
// FUNCIONES DE PROPUESTAS
// ============================================

/**
 * Aceptar una propuesta
 */
async function acceptProposal(proposalId) {
    console.log('✅ Aceptando propuesta:', proposalId);
    
    try {
        const response = await fetch(`/api/workspace-cliente/proposals/${proposalId}/accept`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        console.log('📡 Respuesta aceptar:', response.status);

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al aceptar propuesta');
        }

        const data = await response.json();
        console.log('✅ Propuesta aceptada:', data);
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Cerrar el modal de propuestas
            const modal = document.getElementById('viewProposalsModal');
            if (modal) modal.classList.remove('active');
            
            // Recargar los trabajos para obtener el estado actualizado
            await loadJobs();
            
            console.log('✅ Trabajos actualizados después de aceptar');
        }
    } catch (error) {
        console.error('❌ Error:', error);
        showNotification(error.message || 'Error al aceptar la propuesta', 'error');
    }
}

/**
 * Rechazar una propuesta
 */
async function rejectProposal(proposalId) {
    try {
        const response = await fetch(`/api/workspace-cliente/proposals/${proposalId}/reject`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al rechazar propuesta');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Recargar propuestas
            const currentJob = getCurrentOpenJob();
            if (currentJob) {
                await viewProposals(currentJob.id);
            }
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al rechazar la propuesta', 'error');
    }
}

// ============================================
// FUNCIONES DE BÚSQUEDA
// ============================================

/**
 * Buscar freelancers
 */
async function searchFreelancers(searchTerm = '') {
    try {
        const url = new URL('/api/workspace-cliente/freelancers/search', window.location.origin);
        if (searchTerm) {
            url.searchParams.append('search', searchTerm);
        }

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            throw new Error('Error al buscar freelancers');
        }

        const data = await response.json();
        
        if (data.success) {
            appState.freelancers = data.freelancers;
            if (typeof renderFreelancers === 'function') renderFreelancers();
            return data.freelancers;
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error al buscar freelancers', 'error');
    }
}

// ============================================
// FUNCIONES DE COMPLETAR Y CALIFICAR
// ============================================

/**
 * Marcar trabajo como completado
 */
async function completeJob(jobId) {
    if (!confirm('¿Marcar este trabajo como completado?')) {
        return;
    }

    try {
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}/complete`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al completar trabajo');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            await loadJobs();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al completar el trabajo', 'error');
    }
}

/**
 * Calificar freelancer
 */
async function rateFreelancer(jobId, rating, comment = '') {
    try {
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}/rate`, {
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
            await loadJobs();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al enviar la calificación', 'error');
    }
}

/**
 * Aprobar completación de trabajo
 */
async function approveCompletion(jobId) {
    const approveBtn = document.getElementById('btnApproveJob');
    const originalText = approveBtn ? approveBtn.innerHTML : '';
    
    try {
        // Mostrar spinner
        if (approveBtn) {
            approveBtn.disabled = true;
            approveBtn.innerHTML = '<svg class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity="0.25"></circle><path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"></path></svg> Procesando...';
        }
        
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}/approve-completion`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al aprobar trabajo');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            
            // Cerrar modal de revisión
            closeJobReviewModal();
            
            // Si debe abrir modal de calificación
            if (data.open_rating_modal) {
                setTimeout(() => {
                    openRatingModal(jobId);
                }, 500);
            }
            
            await loadJobs();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al aprobar el trabajo', 'error');
    } finally {
        // Restaurar botón
        if (approveBtn) {
            approveBtn.disabled = false;
            approveBtn.innerHTML = originalText;
        }
    }
}

/**
 * Solicitar correcciones
 */
async function requestCorrections(jobId, message) {
    const form = document.getElementById('correctionsForm');
    const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
    const originalText = submitBtn ? submitBtn.innerHTML : '';
    
    try {
        // Mostrar spinner
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity="0.25"></circle><path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"></path></svg> Enviando...';
        }
        
        const response = await fetch(`/api/workspace-cliente/jobs/${jobId}/request-corrections`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ message })
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error al solicitar correcciones');
        }

        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            closeCorrectionsModal();
            await loadJobs();
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Error al solicitar correcciones', 'error');
    } finally {
        // Restaurar botón
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
}

// ============================================
// FUNCIONES DE UTILIDAD
// ============================================

/**
 * Mostrar notificación
 */
function showNotification(message, type = 'info') {
    // Crear el elemento de notificación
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

    // Remover después de 3 segundos
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/**
 * Obtener el trabajo actualmente abierto en un modal
 */
function getCurrentOpenJob() {
    // Esta función debe ser implementada según tu UI
    // Por ejemplo, podrías guardar el ID del trabajo cuando se abre el modal
    return window.currentOpenJobId ? appState.jobs.find(j => j.id === window.currentOpenJobId) : null;
}

// ============================================
// INTEGRACIÓN CON EL FORMULARIO DE CREACIÓN
// ============================================

/**
 * Manejar el envío del formulario de creación de trabajo
 */
function handleCreateJobSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Obtener los skills como array
    const skillsInput = formData.get('skills');
    const skills = skillsInput ? skillsInput.split(',').map(s => s.trim()).filter(s => s) : [];
    
    const jobData = {
        title: formData.get('title'),
        description: formData.get('description'),
        budget: parseFloat(formData.get('budget')),
        duration: formData.get('duration'),
        category: formData.get('category'),
        skills: skills
    };
    
    createJob(jobData);
}

// ============================================
// INICIALIZACIÓN
// ============================================

/**
 * Las funciones API están disponibles globalmente.
 * La inicialización se maneja desde workspacecliente.js
 * que llama a loadJobs() cuando el DOM está listo.
 */
console.log('Workspace Cliente API loaded');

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
