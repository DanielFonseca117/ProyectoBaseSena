# Sistema de Workspace - Documentación de Integración

## 📋 Resumen

El sistema de Workspace permite a clientes publicar trabajos y a freelancers aplicar a ellos. Ahora cuenta con un backend completo usando Laravel con base de datos real.

---

## 🗄️ Estructura de la Base de Datos

### Tablas Creadas

1. **jobs_workspace** - Trabajos publicados por clientes
   - `id`: ID único del trabajo
   - `client_id`: ID del usuario cliente (FK a users)
   - `title`: Título del trabajo
   - `description`: Descripción detallada
   - `budget`: Presupuesto (decimal)
   - `duration`: Duración estimada
   - `category`: Categoría del trabajo
   - `skills`: Array de habilidades requeridas (JSON)
   - `status`: Estado (published, in-progress, completed, cancelled)
   - `assigned_freelancer_id`: ID del freelancer asignado (FK a users, nullable)
   - `started_at`: Fecha de inicio (nullable)
   - `completed_at`: Fecha de completado (nullable)

2. **proposals** - Propuestas de freelancers
   - `id`: ID único de la propuesta
   - `job_id`: ID del trabajo (FK a jobs_workspace)
   - `freelancer_id`: ID del freelancer (FK a users)
   - `rate`: Tarifa propuesta (decimal)
   - `cover_letter`: Carta de presentación
   - `status`: Estado (pending, accepted, rejected)
   - Constraint UNIQUE: Un freelancer solo puede aplicar una vez por trabajo

3. **job_ratings** - Calificaciones después de completar trabajos
   - `id`: ID único de la calificación
   - `job_id`: ID del trabajo (FK a jobs_workspace)
   - `rated_by`: ID del usuario que califica (FK a users)
   - `rated_user`: ID del usuario calificado (FK a users)
   - `rating`: Calificación de 1 a 5 (integer)
   - `comment`: Comentario opcional
   - Constraint UNIQUE: Un usuario solo puede calificar una vez por trabajo

---

## 🔧 Modelos Laravel

### JobWorkspace (app/Models/JobWorkspace.php)

**Relaciones:**
- `client()`: BelongsTo User - Cliente que publicó el trabajo
- `assignedFreelancer()`: BelongsTo User - Freelancer asignado
- `proposals()`: HasMany Proposal - Propuestas recibidas
- `pendingProposals()`: HasMany Proposal - Solo propuestas pendientes
- `ratings()`: HasMany JobRating - Calificaciones del trabajo

**Scopes:**
- `published()`: Trabajos publicados
- `inProgress()`: Trabajos en progreso
- `completed()`: Trabajos completados
- `forClient($clientId)`: Trabajos de un cliente específico
- `forFreelancer($freelancerId)`: Trabajos de un freelancer específico

**Métodos:**
- `canReceiveProposals()`: Verifica si puede recibir propuestas
- `assignToFreelancer($freelancerId)`: Asigna el trabajo a un freelancer
- `markAsCompleted()`: Marca el trabajo como completado

### Proposal (app/Models/Proposal.php)

**Relaciones:**
- `job()`: BelongsTo JobWorkspace
- `freelancer()`: BelongsTo User

**Scopes:**
- `pending()`: Propuestas pendientes
- `accepted()`: Propuestas aceptadas
- `rejected()`: Propuestas rechazadas
- `forFreelancer($freelancerId)`: Propuestas de un freelancer
- `forJob($jobId)`: Propuestas de un trabajo

**Métodos:**
- `accept()`: Acepta la propuesta y rechaza las demás del mismo trabajo
- `reject()`: Rechaza la propuesta

### JobRating (app/Models/JobRating.php)

**Relaciones:**
- `job()`: BelongsTo JobWorkspace
- `rater()`: BelongsTo User - Usuario que califica
- `ratedUser()`: BelongsTo User - Usuario calificado

### User (app/Models/User.php) - Relaciones Agregadas

**Nuevas relaciones:**
- `publishedJobs()`: HasMany JobWorkspace - Trabajos publicados como cliente
- `assignedJobs()`: HasMany JobWorkspace - Trabajos asignados como freelancer
- `proposals()`: HasMany Proposal - Propuestas enviadas como freelancer
- `ratingsReceived()`: HasMany JobRating - Calificaciones recibidas
- `ratingsGiven()`: HasMany JobRating - Calificaciones dadas
- `averageRating()`: Promedio de calificaciones recibidas

---

## 🛣️ Rutas API

### Workspace Cliente (Prefix: `/api/workspace-cliente`)

| Método | Ruta | Controlador | Descripción |
|--------|------|-------------|-------------|
| GET | `/jobs` | `index` | Obtener todos los trabajos del cliente |
| POST | `/jobs` | `store` | Crear nuevo trabajo |
| PUT | `/jobs/{id}` | `update` | Actualizar trabajo |
| DELETE | `/jobs/{id}` | `destroy` | Eliminar trabajo |
| GET | `/jobs/{id}/proposals` | `getProposals` | Obtener propuestas de un trabajo |
| POST | `/proposals/{id}/accept` | `acceptProposal` | Aceptar propuesta |
| POST | `/proposals/{id}/reject` | `rejectProposal` | Rechazar propuesta |
| GET | `/freelancers/search` | `searchFreelancers` | Buscar freelancers |
| POST | `/jobs/{id}/complete` | `completeJob` | Marcar trabajo como completado |
| POST | `/jobs/{id}/rate` | `rateFreelancer` | Calificar freelancer |

### Workspace Freelancer (Prefix: `/api/workspace-freelancer`)

| Método | Ruta | Controlador | Descripción |
|--------|------|-------------|-------------|
| GET | `/jobs/explore` | `exploreJobs` | Explorar trabajos disponibles |
| POST | `/jobs/{id}/apply` | `applyToJob` | Aplicar a un trabajo |
| GET | `/proposals` | `myProposals` | Obtener mis propuestas |
| GET | `/jobs/assigned` | `myJobs` | Obtener trabajos asignados |
| GET | `/jobs/history` | `history` | Obtener historial de trabajos |
| DELETE | `/proposals/{id}` | `withdrawProposal` | Retirar propuesta |
| POST | `/jobs/{id}/rate` | `rateClient` | Calificar cliente |
| PUT | `/jobs/{id}/status` | `updateJobStatus` | Actualizar estado del trabajo |

---

## 🎯 Controladores

### WorkspaceClienteController

**Funcionalidades principales:**
- Gestión completa de trabajos (CRUD)
- Visualización de propuestas recibidas
- Aceptar/rechazar propuestas
- Búsqueda de freelancers
- Marcar trabajos como completados
- Sistema de calificaciones

**Validaciones:**
- Solo el dueño del trabajo puede editarlo/eliminarlo
- Solo se pueden editar trabajos en estado "published"
- Solo se pueden completar trabajos en estado "in-progress"
- Solo se puede calificar una vez por trabajo

### WorkspaceFreelancerController

**Funcionalidades principales:**
- Explorar trabajos disponibles con filtros
- Aplicar a trabajos con propuesta personalizada
- Ver mis propuestas enviadas
- Ver trabajos asignados (en progreso)
- Ver historial de trabajos completados
- Retirar propuestas pendientes
- Sistema de calificaciones para clientes

**Validaciones:**
- No se puede aplicar al propio trabajo
- No se puede aplicar dos veces al mismo trabajo
- Solo se pueden retirar propuestas pendientes
- Solo se puede calificar trabajos completados

---

## 📡 Integración Frontend

### Archivos JavaScript Creados

1. **workspacecliente-api.js** - Funciones API para clientes
2. **workspacefreelancer-api.js** - Funciones API para freelancers

### Funciones Principales (Cliente)

```javascript
// Cargar trabajos
await loadJobs();

// Crear trabajo
await createJob({
    title: 'Título',
    description: 'Descripción',
    budget: 1000,
    duration: '2 semanas',
    category: 'Desarrollo Web',
    skills: ['React', 'Node.js']
});

// Aceptar propuesta
await acceptProposal(proposalId);

// Calificar freelancer
await rateFreelancer(jobId, 5, 'Excelente trabajo');
```

### Funciones Principales (Freelancer)

```javascript
// Explorar trabajos con filtros
await loadExploreJobs({
    category: 'Desarrollo Web',
    min_budget: 500,
    max_budget: 2000,
    search: 'React'
});

// Aplicar a trabajo
await applyToJob(jobId, {
    rate: 1000,
    cover_letter: 'Mi propuesta...'
});

// Calificar cliente
await rateClient(jobId, 5, 'Buen cliente');
```

---

## 🔄 Flujo Completo del Sistema

### 1. Cliente Publica Trabajo
```
1. Cliente crea trabajo desde workspace-cliente
2. POST /api/workspace-cliente/jobs
3. Trabajo guardado con status='published'
4. Trabajo visible en explorar trabajos (freelancers)
```

### 2. Freelancer Aplica
```
1. Freelancer ve trabajo en explorar
2. Envía propuesta con tarifa y carta
3. POST /api/workspace-freelancer/jobs/{id}/apply
4. Propuesta guardada con status='pending'
5. Cliente ve propuesta en su trabajo
```

### 3. Cliente Acepta Propuesta
```
1. Cliente revisa propuestas recibidas
2. POST /api/workspace-cliente/proposals/{id}/accept
3. Sistema automáticamente:
   - Acepta la propuesta seleccionada
   - Rechaza las demás propuestas del mismo trabajo
   - Asigna el freelancer al trabajo
   - Cambia status del trabajo a 'in-progress'
   - Registra fecha de inicio
```

### 4. Trabajo Completado
```
1. Freelancer o cliente marca como completado
2. POST /api/workspace-cliente/jobs/{id}/complete
3. Status cambia a 'completed'
4. Se registra fecha de completado
5. Ambos pueden calificar
```

### 5. Sistema de Calificaciones
```
1. Cliente califica freelancer:
   POST /api/workspace-cliente/jobs/{id}/rate
   
2. Freelancer califica cliente:
   POST /api/workspace-freelancer/jobs/{id}/rate
   
3. Calificaciones aparecen en perfiles
4. Se calcula promedio de calificaciones
```

---

## 🔒 Seguridad y Validaciones

### Authorization
- Todos los endpoints requieren autenticación (middleware 'auth')
- Rol 'cliente' requerido para acceder a workspace
- Solo el dueño puede modificar sus propios recursos

### Validaciones de Negocio
1. Un freelancer no puede aplicar dos veces al mismo trabajo (constraint UNIQUE)
2. Solo se puede calificar una vez por trabajo (constraint UNIQUE)
3. Solo se pueden editar trabajos en estado 'published'
4. Solo se pueden aceptar propuestas de trabajos en estado 'published'
5. Al aceptar una propuesta, las demás se rechazan automáticamente

### Protección CSRF
- Todos los POST/PUT/DELETE requieren token CSRF
- Token incluido en header `X-CSRF-TOKEN`

---

## 📝 Formato de Respuestas API

### Respuesta Exitosa
```json
{
    "success": true,
    "message": "Operación exitosa",
    "data": { ... }
}
```

### Respuesta de Error
```json
{
    "success": false,
    "message": "Descripción del error",
    "errors": { ... }  // Opcional, para errores de validación
}
```

---

## 🚀 Próximos Pasos para Integración Completa

### 1. Actualizar Views
Agregar los nuevos archivos JavaScript en las vistas:

```blade
<!-- workspace-cliente.blade.php -->
<script src="{{ asset('js/home/workspacecliente-api.js') }}"></script>

<!-- workspace-freelancer.blade.php -->
<script src="{{ asset('js/home/workspacefreelancer-api.js') }}"></script>
```

### 2. Reemplazar Datos Mock
- Reemplazar funciones en workspacecliente.js con las de workspacecliente-api.js
- Reemplazar funciones en workspacefreelancer.js con las de workspacefreelancer-api.js
- Mantener las funciones de renderizado UI existentes

### 3. Agregar CSRF Token
Asegurarse de que todas las vistas tengan el meta tag:

```blade
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### 4. Testear Flujo Completo
1. Crear usuario cliente
2. Publicar trabajo desde workspace-cliente
3. Crear usuario freelancer
4. Aplicar a trabajo desde workspace-freelancer
5. Aceptar propuesta desde workspace-cliente
6. Completar trabajo
7. Calificar ambas partes

---

## 🐛 Debugging

### Ver Errores en Consola
```javascript
console.log('Estado actual:', appState);
```

### Ver Respuestas de API
Las funciones ya incluyen console.error para errores.

### Verificar Base de Datos
```sql
-- Ver trabajos
SELECT * FROM jobs_workspace;

-- Ver propuestas
SELECT * FROM proposals;

-- Ver calificaciones
SELECT * FROM job_ratings;

-- Ver trabajos con propuestas
SELECT j.title, COUNT(p.id) as proposals_count
FROM jobs_workspace j
LEFT JOIN proposals p ON j.id = p.job_id
GROUP BY j.id;
```

---

## ✅ Estado Actual del Sistema

- ✅ Migraciones ejecutadas correctamente
- ✅ Modelos creados con relaciones
- ✅ Controladores con lógica completa
- ✅ Rutas API configuradas
- ✅ Archivos JavaScript API creados
- ⏳ Pendiente: Integrar JavaScript en las vistas
- ⏳ Pendiente: Reemplazar datos mock
- ⏳ Pendiente: Testing completo

---

## 📚 Recursos Adicionales

### Archivos Importantes
- Modelos: `app/Models/JobWorkspace.php`, `Proposal.php`, `JobRating.php`
- Controladores: `app/Http/Controllers/WorkspaceClienteController.php`, `WorkspaceFreelancerController.php`
- Migraciones: `database/migrations/2025_12_14_000001_create_jobs_workspace_table.php` (y siguientes)
- JavaScript: `public/js/home/workspacecliente-api.js`, `workspacefreelancer-api.js`
- Rutas: `routes/web.php` (líneas del grupo workspace)

### Comandos Útiles
```bash
# Revertir migraciones
php artisan migrate:rollback

# Limpiar caché
php artisan cache:clear
php artisan config:clear

# Ver rutas
php artisan route:list --name=workspace
```
