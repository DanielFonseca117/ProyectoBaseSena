@extends('home.layouts.app')

@section('title', 'Perfil | Freeland')


@push('styles')
<link href="{{ asset('css/home/inicio.css') }}" rel="stylesheet">
<link href="{{ asset('css/home/perfil.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/home/inicio.js') }}"></script>
<script src="{{ asset('js/home/perfil.js') }}"></script>
@endpush

@section('content')
            <!-- Contenido Principal -->
        <main class="main-content">
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-cover" id="profile-cover">
                            <button id="cover-upload-btn" class="cover-upload-btn" title="Cambiar foto de portada" aria-label="Cambiar foto de portada">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M21 19V7a2 2 0 0 0-2-2h-3l-2-2H10L8 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="13" r="3" stroke="currentColor" stroke-width="1.6"/>
                                </svg>
                            </button>
                        </div>
                        <div class="profile-info">
                            <div class="profile-avatar-wrapper">
                                <div class="profile-avatar-large" id="profile-avatar" title="Foto de perfil">DR</div>
                                <button id="avatar-upload-btn" class="avatar-upload-btn" title="Cambiar foto de perfil" aria-label="Cambiar foto de perfil">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect x="3" y="7" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="M8 7l1.5-2h5L16 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="12" cy="13" r="3" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                </button>
                                <input type="file" id="avatar-input" accept="image/*" style="display:none">
                                <input type="file" id="cover-input" accept="image/*" style="display:none">
                             </div>
                            <div class="profile-details">
                                <h2 class="profile-name">Dual Rol</h2>
                                <p class="profile-title">Desarrollador Full Stack & Diseñador UX/UI</p>
                                <div class="profile-meta">
                                    <span class="meta-item" id="profile-location">📍 Bogotá, Colombia</span>
                                    <span class="meta-item rating-item" id="rating-display" style="cursor: pointer;" title="Ver reseñas">⭐ 4.9 (127 reseñas)</span>
                                    <span class="status-badge" id="status-badge">
                                        <span class="status-dot available" id="status-dot"></span>
                                        <span id="status-text">Disponible</span>
                                    </span>
                                </div>
                            </div>
                            <!-- Botón de editar perfil -->
                            <div class="profile-actions">
                                <button class="btn-primary" id="edit-profile-btn">✏️ Editar Perfil</button>
                                <button class="btn-secondary" id="send-request-btn" onclick="openCreateJobModalStandalone()">💬 Enviar Solicitud</button>
                            </div>
                        </div>
                    </div>

                    <div class="profile-body">
                        <div class="profile-section">
                            <div class="section-header">
                                <h3 class="section-title">📊 Estadísticas</h3>
                            </div>
                            <div class="profile-stats">
                                <!-- Las estadísticas se cargarán dinámicamente -->
                            </div>
                        </div>

                        <div class="profile-section">
                            <div class="section-header">
                                <h3 class="section-title">👋 Sobre mí</h3>
                            </div>
                            <p class="about-text" id="about-text">
                                Profesional apasionado por crear experiencias digitales excepcionales. Con más de 5 años de experiencia en desarrollo web y diseño de interfaces, me especializo en transformar ideas complejas en soluciones funcionales, intuitivas y visualmente atractivas que generan impacto real en los negocios.
                            </p>
                        </div>

                        <div class="profile-section">
                            <div class="section-header">
                                <!-- Botón de editar habilidades -->
                                <h3 class="section-title">🔧 Habilidades</h3>
                                <button class="btn-edit" id="edit-skills-btn">+ Gestionar</button>
                            </div>
                            <div class="skills-grid" id="skills-container">
                                <span class="skill-tag">JavaScript</span>
                                <span class="skill-tag">React</span>
                                <span class="skill-tag">Node.js</span>
                                <span class="skill-tag">Python</span>
                                <span class="skill-tag">Figma</span>
                                <span class="skill-tag">UI/UX Design</span>
                                <span class="skill-tag">MongoDB</span>
                                <span class="skill-tag">Git</span>
                            </div>
                        </div>

                        <div class="profile-section">
                            <div class="section-header">
                                <h3 class="section-title">🎨 Portafolio</h3>
                                <!-- Botón de editar portafolio -->
                                <button class="btn-edit" id="manage-portfolio-btn">+ Gestionar</button>
                            </div>
                            <div class="portfolio-grid" id="portfolio-container">
                                <div class="portfolio-item">
                                    <div class="portfolio-image"></div>
                                    <div class="portfolio-content">
                                        <h4 class="portfolio-title">E-commerce Platform</h4>
                                        <p class="portfolio-description">Plataforma completa de comercio electrónico con sistema de pagos integrado y panel administrativo avanzado.</p>
                                        <div class="portfolio-tags">
                                            <span class="portfolio-tag">React</span>
                                            <span class="portfolio-tag">Node.js</span>
                                            <span class="portfolio-tag">Stripe</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="portfolio-item">
                                    <div class="portfolio-image"></div>
                                    <div class="portfolio-content">
                                        <h4 class="portfolio-title">App de Finanzas Personales</h4>
                                        <p class="portfolio-description">Aplicación móvil para gestión de finanzas personales con análisis predictivo y sincronización en la nube.</p>
                                        <div class="portfolio-tags">
                                            <span class="portfolio-tag">React Native</span>
                                            <span class="portfolio-tag">UI/UX</span>
                                            <span class="portfolio-tag">Firebase</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="portfolio-item">
                                    <div class="portfolio-image"></div>
                                    <div class="portfolio-content">
                                        <h4 class="portfolio-title">Dashboard Analytics</h4>
                                        <p class="portfolio-description">Sistema de visualización de datos en tiempo real con múltiples integraciones empresariales.</p>
                                        <div class="portfolio-tags">
                                            <span class="portfolio-tag">Vue.js</span>
                                            <span class="portfolio-tag">D3.js</span>
                                            <span class="portfolio-tag">WebSockets</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="profile-section">
                            <div class="section-header">
                                <h3 class="section-title">💼 Experiencia</h3>
                                <!-- Botón de editar experiencia -->
                                <button class="btn-edit" id="manage-experience-btn">+ Gestionar</button>
                            </div>
                            <div id="experience-container">
                                <!-- Las experiencias se cargarán dinámicamente -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal de edición de perfil -->
    <div class="modal" id="edit-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Editar Perfil</h3>
                <button class="modal-close" id="close-modal">×</button>
            </div>        

            

            <form id="edit-form">
                <div class="form-group">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-input" id="edit-name" value="Dual Rol" placeholder="Tu nombre">
                </div>
                <div class="form-group">
                    <label class="form-label">Título Profesional</label>
                    <input type="text" class="form-input" id="edit-title" value="Desarrollador Full Stack & Diseñador UX/UI" placeholder="Tu título">
                </div>
                <div class="form-group">
                    <label class="form-label">Ubicación</label>
                    <input type="text" class="form-input" id="edit-location" value="Bogotá, Colombia" placeholder="Tu ubicación">
                </div>
                <div class="form-group">
                    <label class="form-label">Sobre mí</label>
                    <textarea class="form-textarea" id="edit-about" placeholder="Cuéntanos sobre ti...">Profesional apasionado por crear experiencias digitales excepcionales. Con más de 5 años de experiencia en desarrollo web y diseño de interfaces, me especializo en transformar ideas complejas en soluciones funcionales, intuitivas y visualmente atractivas que generan impacto real en los negocios.</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select class="form-input" id="status-select">
                        <option value="Disponible">Disponible</option>
                        <option value="Ocupado">Ocupado</option>
                        <option value="No disponible">No disponible</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn-primary" style="flex: 1;">Guardar Cambios</button>
                    <button type="button" class="btn-secondary" id="cancel-btn" style="flex: 1;">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de gestión de habilidades -->
    <div class="modal" id="skills-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Gestionar Habilidades</h3>
                <button class="modal-close" id="close-skills-modal">×</button>
            </div>
            
            <!-- Formulario para agregar nueva habilidad -->
            <form id="add-skill-form" style="margin-bottom: 24px;">
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">Agregar Nueva Habilidad</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" class="form-input" id="new-skill-input" placeholder="Ej: Docker, AWS, React Native..." required>
                        <button type="submit" class="btn-primary" style="white-space: nowrap;">+ Agregar</button>
                    </div>
                </div>
            </form>

            <!-- Lista de habilidades actuales -->
            <div style="margin-bottom: 16px;">
                <label class="form-label">Habilidades Actuales</label>
                <div id="modal-skills-list" style="max-height: 300px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 8px; padding: 16px;">
                    <!-- Las habilidades se cargarán aquí dinámicamente -->
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="button" class="btn-primary" id="save-skills-btn" style="flex: 1;">Guardar Cambios</button>
                <button type="button" class="btn-secondary" id="cancel-skills-btn" style="flex: 1;">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- Modal de gestión de portafolio -->
    <div class="modal" id="portfolio-modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title">Gestionar Portafolio</h3>
                <button class="modal-close" id="close-portfolio-modal">×</button>
            </div>
            
            <!-- Formulario para agregar/editar proyecto -->
            <form id="portfolio-form" style="margin-bottom: 24px;">
                <input type="hidden" id="portfolio-id">
                <div class="form-group">
                    <label class="form-label">Título del Proyecto</label>
                    <input type="text" class="form-input" id="portfolio-title" placeholder="Ej: E-commerce Platform" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-textarea" id="portfolio-description" placeholder="Describe tu proyecto..." required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Tecnologías (separadas por coma)</label>
                    <input type="text" class="form-input" id="portfolio-tags" placeholder="Ej: React, Node.js, MongoDB" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Color del Proyecto (opcional)</label>
                    <input type="color" class="form-input" id="portfolio-color" value="#660099">
                </div>
                <button type="submit" class="btn-primary" style="width: 100%;" id="portfolio-submit-btn">+ Agregar Proyecto</button>
            </form>

            <!-- Lista de proyectos actuales -->
            <div style="margin-bottom: 16px;">
                <label class="form-label">Proyectos Actuales</label>
                <div id="modal-portfolio-list" style="max-height: 300px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 8px; padding: 16px;">
                    <!-- Los proyectos se cargarán aquí dinámicamente -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de gestión de experiencia -->
    <div class="modal" id="experience-modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title">Gestionar Experiencia</h3>
                <button class="modal-close" id="close-experience-modal">×</button>
            </div>
            
            <!-- Formulario para agregar/editar experiencia -->
            <form id="experience-form" style="margin-bottom: 24px;">
                <input type="hidden" id="experience-id">
                <div class="form-group">
                    <label class="form-label">Cargo</label>
                    <input type="text" class="form-input" id="experience-title" placeholder="Ej: Senior Full Stack Developer" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Empresa</label>
                    <input type="text" class="form-input" id="experience-company" placeholder="Ej: Tech Solutions Inc." required>
                </div>
                <div class="form-group">
                    <label class="form-label">Período</label>
                    <input type="text" class="form-input" id="experience-date" placeholder="Ej: 2021 - Presente" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-textarea" id="experience-description" placeholder="Describe tu experiencia..." required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Ícono (emoji)</label>
                    <input type="text" class="form-input" id="experience-icon" placeholder="Ej: 💻" maxlength="2" required>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%;" id="experience-submit-btn">+ Agregar Experiencia</button>
            </form>

            <!-- Lista de experiencias actuales -->
            <div style="margin-bottom: 16px;">
                <label class="form-label">Experiencias Actuales</label>
                <div id="modal-experience-list" style="max-height: 300px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 8px; padding: 16px;">
                    <!-- Las experiencias se cargarán aquí dinámicamente -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de reseñas y calificaciones (Solo visualización) -->
    <div class="modal" id="reviews-modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h3 class="modal-title">⭐ Reseñas y Calificaciones</h3>
                <button class="modal-close" id="close-reviews-modal">×</button>
            </div>
            
            <!-- Resumen de calificación -->
            <div style="text-align: center; padding: 20px; background: var(--sidebar-bg); border-radius: 12px; margin-bottom: 24px;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-color);" id="avg-rating-display">4.9</div>
                <div style="font-size: 18px; color: var(--text-secondary); margin-top: 8px;">
                    <span id="total-reviews-display">5 reseñas</span>
                </div>
                <div style="display: flex; justify-content: center; gap: 4px; margin-top: 12px; font-size: 24px;" id="stars-display">
                    ⭐⭐⭐⭐⭐
                </div>
            </div>

            <!-- Lista de reseñas -->
            <div style="margin-bottom: 16px;">
                <label class="form-label">Reseñas Recientes</label>
                <div id="reviews-list" style="max-height: 400px; overflow-y: auto;">
                    <!-- Las reseñas se cargarán aquí dinámicamente -->
                </div>
            </div>
            
            <div style="text-align: center; padding: 16px; background: var(--sidebar-bg); border-radius: 8px; color: var(--text-secondary); font-size: 14px;">
                💡 Las reseñas se reciben después de completar proyectos
            </div>
        </div>
    </div>

    <!-- Botón menú móvil -->
    <button class="menu-toggle" id="menu-toggle">☰</button>

    <script src="Js/profile-sync.js"></script>
    <script src="js/perfil.js"></script>

    <!-- Publicar Trabajo - Modal independiente -->
    <div class="modal" id="jobModalStandalone">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Publicar Trabajo</h2>
                <button class="modal-close" id="closeJobModalStandalone">×</button>
            </div>

            <form id="jobFormStandalone">
                <div class="form-group">
                    <label for="jobTitleStandalone">Título del Trabajo solicitado</label>
                    <input type="text" id="jobTitleStandalone" class="form-input" placeholder="Ej: Diseño de Logo para Startup" required>
                </div>

                <div class="form-group">
                    <label for="jobDescriptionStandalone">Descripción</label>
                    <textarea id="jobDescriptionStandalone" class="form-textarea" placeholder="Describe detalladamente lo que necesitas..." required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobBudgetStandalone">Presupuesto</label>
                        <div class="input-wrapper">
                            <span class="input-prefix">$</span>
                            <input type="number" id="jobBudgetStandalone" class="form-input" placeholder="0.00" step="0.01">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="jobDurationStandalone">Duración Estimada</label>
                        <input type="text" id="jobDurationStandalone" class="form-input" placeholder="Ej: 2 semanas">
                    </div>
                </div>

                <div class="form-group">
                    <label for="jobCategoryStandalone">Categoría</label>
                    <select id="jobCategoryStandalone" class="form-input">
                        <option value="">Seleccionar categoría</option>
                        <option>Diseño y Creatividad</option>
                        <option>Desarrollo Web</option>
                        <option>Desarrollo Móvil</option>
                        <option>Marketing Digital</option>
                        <option>Redacción y Contenido</option>
                        <option>Video y Animación</option>
                        <option>Consultoría</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="jobSkillsStandalone">Habilidades Requeridas</label>
                    <input type="text" id="jobSkillsStandalone" class="form-input" placeholder="Separar con comas: React, Node.js, MongoDB">
                    <p class="form-hint">Ingresa las habilidades separadas por comas</p>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-secondary" id="cancelJobModalStandalone">Cancelar</button>
                    <button type="submit" class="btn-primary">Enviar solicitud</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (function(){
        window.openCreateJobModalStandalone = function() {
            const modal = document.getElementById('jobModalStandalone');
            if (modal) modal.classList.add('active');
        };

        const modal = document.getElementById('jobModalStandalone');
        const closeBtn = document.getElementById('closeJobModalStandalone');
        const cancelBtn = document.getElementById('cancelJobModalStandalone');
        const form = document.getElementById('jobFormStandalone');

        if (closeBtn) closeBtn.addEventListener('click', () => modal.classList.remove('active'));
        if (cancelBtn) cancelBtn.addEventListener('click', () => modal.classList.remove('active'));
        if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('active'); });

        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const title = document.getElementById('jobTitleStandalone').value.trim();
                if (!title) {
                    if (typeof showNotification === 'function') showNotification('Por favor ingresa un título', 'error');
                    else alert('Por favor ingresa un título');
                    return;
                }
                if (typeof showNotification === 'function') showNotification('Solicitud enviada', 'success');
                else alert('Solicitud enviada');
                modal.classList.remove('active');
                form.reset();
            });
        }
    })();
    </script>
    
@endsection