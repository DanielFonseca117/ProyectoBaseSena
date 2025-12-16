<?php

namespace App\Http\Controllers;

use App\Models\JobWorkspace;
use App\Models\Proposal;
use App\Models\User;
use App\Models\JobRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkspaceClienteController extends Controller
{
    // Obtener todos los trabajos del cliente
    public function index()
    {
        $jobs = Auth::user()->publishedJobs()
            ->with(['proposals.freelancer', 'assignedFreelancer', 'ratings', 'completionRequest'])
            ->withCount(['proposals as pending_proposals_count' => function($query) {
                $query->where('status', 'pending');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'jobs' => $jobs
        ]);
    }

    // Crear un nuevo trabajo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric|min:0',
            'duration' => 'required|string',
            'category' => 'required|string',
            'skills' => 'required|array',
            'skills.*' => 'string'
        ]);

        $job = Auth::user()->publishedJobs()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'budget' => $validated['budget'],
            'duration' => $validated['duration'],
            'category' => $validated['category'],
            'skills' => $validated['skills'],
            'status' => 'published'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Trabajo publicado exitosamente',
            'job' => $job
        ]);
    }

    // Actualizar un trabajo
    public function update(Request $request, $id)
    {
        $job = Auth::user()->publishedJobs()->findOrFail($id);

        // Solo se puede actualizar si está en estado 'published'
        if ($job->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes editar trabajos publicados'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'budget' => 'sometimes|numeric|min:0',
            'duration' => 'sometimes|string',
            'category' => 'sometimes|string',
            'skills' => 'sometimes|array',
            'skills.*' => 'string'
        ]);

        $job->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Trabajo actualizado exitosamente',
            'job' => $job
        ]);
    }

    // Eliminar un trabajo
    public function destroy($id)
    {
        $job = Auth::user()->publishedJobs()->findOrFail($id);

        // Solo se puede eliminar si está en estado 'published'
        if ($job->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes eliminar trabajos publicados'
            ], 403);
        }

        $job->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trabajo eliminado exitosamente'
        ]);
    }

    // Obtener historial de trabajos completados
    public function getHistory()
    {
        $completedJobs = Auth::user()->publishedJobs()
            ->where('status', 'completed')
            ->with(['assignedFreelancer', 'ratings'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'jobs' => $completedJobs
        ]);
    }

    // Obtener propuestas de un trabajo específico
    public function getProposals($jobId)
    {
        $job = Auth::user()->publishedJobs()->findOrFail($jobId);

        $proposals = $job->proposals()
            ->with([
                'freelancer',
                'freelancer.ratingsReceived',
                'freelancer.assignedJobs'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'proposals' => $proposals
        ]);
    }

    // Aceptar una propuesta
    public function acceptProposal($proposalId)
    {
        $proposal = Proposal::with('job')->findOrFail($proposalId);

        // Verificar que el trabajo pertenece al cliente autenticado
        if ($proposal->job->client_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para aceptar esta propuesta'
            ], 403);
        }

        // Verificar que el trabajo está en estado 'published'
        if ($proposal->job->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Este trabajo ya no está disponible'
            ], 400);
        }

        $proposal->accept();

        return response()->json([
            'success' => true,
            'message' => 'Propuesta aceptada. El trabajo ha iniciado.',
            'proposal' => $proposal->fresh(['job', 'freelancer'])
        ]);
    }

    // Rechazar una propuesta
    public function rejectProposal($proposalId)
    {
        $proposal = Proposal::with('job')->findOrFail($proposalId);

        // Verificar que el trabajo pertenece al cliente autenticado
        if ($proposal->job->client_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para rechazar esta propuesta'
            ], 403);
        }

        $proposal->reject();

        return response()->json([
            'success' => true,
            'message' => 'Propuesta rechazada',
            'proposal' => $proposal
        ]);
    }

    // Buscar freelancers
    public function searchFreelancers(Request $request)
    {
        $query = User::whereHas('roles', function($q) {
            $q->where('name', 'cliente'); // Asumiendo que freelancers también tienen rol 'cliente'
        })->where('id', '!=', Auth::id());

        // Filtros
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $freelancers = $query->with(['ratingsReceived'])
            ->get()
            ->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar,
                    'rating' => round($user->averageRating() ?? 0, 1),
                    'completedJobs' => $user->assignedJobs()->completed()->count()
                ];
            });

        return response()->json([
            'success' => true,
            'freelancers' => $freelancers
        ]);
    }

    // Marcar trabajo como completado
    public function completeJob($jobId)
    {
        $job = Auth::user()->publishedJobs()->findOrFail($jobId);

        if ($job->status !== 'in-progress') {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes completar trabajos en progreso'
            ], 400);
        }

        $job->markAsCompleted();

        return response()->json([
            'success' => true,
            'message' => 'Trabajo marcado como completado',
            'job' => $job
        ]);
    }

    // Calificar freelancer
    public function rateFreelancer(Request $request, $jobId)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $job = Auth::user()->publishedJobs()->findOrFail($jobId);

        if ($job->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes calificar trabajos completados'
            ], 400);
        }

        if (!$job->assigned_freelancer_id) {
            return response()->json([
                'success' => false,
                'message' => 'No hay freelancer asignado para calificar'
            ], 400);
        }

        // Verificar que no haya calificado antes
        $existingRating = JobRating::where('job_id', $jobId)
            ->where('rated_by', Auth::id())
            ->first();

        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message' => 'Ya has calificado este trabajo'
            ], 400);
        }

        $rating = JobRating::create([
            'job_id' => $jobId,
            'rated_by' => Auth::id(),
            'rated_user' => $job->assigned_freelancer_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Calificación enviada exitosamente',
            'rating' => $rating
        ]);
    }

    // Aprobar completación del trabajo
    public function approveCompletion($jobId)
    {
        $job = Auth::user()->publishedJobs()->with(['assignedFreelancer', 'completionRequest'])->findOrFail($jobId);

        if ($job->status !== 'pending-approval') {
            return response()->json([
                'success' => false,
                'message' => 'Este trabajo no está pendiente de aprobación'
            ], 400);
        }

        // Marcar trabajo como completado
        $job->markAsCompleted();

        // Actualizar solicitud de completación
        if ($job->completionRequest) {
            $job->completionRequest->update([
                'status' => 'approved',
                'reviewed_at' => now()
            ]);
        }

        // Notificar al freelancer
        \App\Services\WorkspaceNotificationService::notifyJobApproved($job);

        return response()->json([
            'success' => true,
            'message' => 'Trabajo aprobado exitosamente',
            'job' => $job,
            'open_rating_modal' => true // Indicador para abrir modal de calificación
        ]);
    }

    // Solicitar correcciones
    public function requestCorrections(Request $request, $jobId)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $job = Auth::user()->publishedJobs()->with(['assignedFreelancer', 'client', 'completionRequest'])->findOrFail($jobId);

        if ($job->status !== 'pending-approval') {
            return response()->json([
                'success' => false,
                'message' => 'Este trabajo no está pendiente de aprobación'
            ], 400);
        }

        // Volver a in-progress
        $job->update(['status' => 'in-progress']);

        // Actualizar solicitud de completación
        if ($job->completionRequest) {
            $job->completionRequest->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['message'],
                'reviewed_at' => now()
            ]);
        }

        // Notificar al freelancer con las correcciones
        \App\Services\WorkspaceNotificationService::notifyCorrectionsRequested($job, $validated['message']);

        return response()->json([
            'success' => true,
            'message' => 'Correcciones enviadas al freelancer',
            'job' => $job
        ]);
    }
}
