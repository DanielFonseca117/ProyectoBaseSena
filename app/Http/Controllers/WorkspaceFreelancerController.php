<?php

namespace App\Http\Controllers;

use App\Models\JobWorkspace;
use App\Models\Proposal;
use App\Models\JobRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkspaceFreelancerController extends Controller
{
    // Explorar trabajos disponibles
    public function exploreJobs(Request $request)
    {
        $query = JobWorkspace::published()
            ->with(['client', 'proposals'])
            ->where('client_id', '!=', Auth::id());

        // Filtros
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('min_budget')) {
            $query->where('budget', '>=', $request->min_budget);
        }

        if ($request->has('max_budget')) {
            $query->where('budget', '<=', $request->max_budget);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('skills')) {
            $skills = $request->skills;
            $query->where(function($q) use ($skills) {
                foreach ($skills as $skill) {
                    $q->orWhereJsonContains('skills', $skill);
                }
            });
        }

        $jobs = $query->orderBy('created_at', 'desc')->get();

        // Agregar información de si el freelancer ya aplicó
        $jobs->map(function($job) {
            $job->has_applied = $job->proposals()
                ->where('freelancer_id', Auth::id())
                ->exists();
            return $job;
        });

        return response()->json([
            'success' => true,
            'jobs' => $jobs
        ]);
    }

    // Aplicar a un trabajo
    public function applyToJob(Request $request, $jobId)
    {
        $validated = $request->validate([
            'rate' => 'required|numeric|min:0',
            'cover_letter' => 'required|string'
        ]);

        $job = JobWorkspace::published()->findOrFail($jobId);

        // Verificar que no sea el propio trabajo
        if ($job->client_id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes aplicar a tu propio trabajo'
            ], 400);
        }

        // Verificar que no haya aplicado antes
        $existingProposal = Proposal::where('job_id', $jobId)
            ->where('freelancer_id', Auth::id())
            ->first();

        if ($existingProposal) {
            return response()->json([
                'success' => false,
                'message' => 'Ya has aplicado a este trabajo'
            ], 400);
        }

        $proposal = Proposal::create([
            'job_id' => $jobId,
            'freelancer_id' => Auth::id(),
            'rate' => $validated['rate'],
            'cover_letter' => $validated['cover_letter'],
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Propuesta enviada exitosamente',
            'proposal' => $proposal->load(['job', 'freelancer'])
        ]);
    }

    // Obtener propuestas del freelancer
    public function myProposals()
    {
        $proposals = Auth::user()->proposals()
            ->with(['job.client'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'proposals' => $proposals
        ]);
    }

    // Obtener trabajos asignados (en progreso)
    public function myJobs()
    {
        $jobs = Auth::user()->assignedJobs()
            ->with(['client', 'ratings', 'completionRequest'])
            ->whereIn('status', ['in-progress', 'pending-approval'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'jobs' => $jobs
        ]);
    }

    // Obtener historial de trabajos completados
    public function history()
    {
        $jobs = Auth::user()->assignedJobs()
            ->where('status', 'completed')
            ->with(['client', 'ratings', 'completionRequest'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'jobs' => $jobs
        ]);
    }

    // Retirar propuesta (solo si está pendiente)
    public function withdrawProposal($proposalId)
    {
        $proposal = Auth::user()->proposals()->findOrFail($proposalId);

        if ($proposal->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes retirar propuestas pendientes'
            ], 400);
        }

        $proposal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Propuesta retirada exitosamente'
        ]);
    }

    // Calificar cliente
    public function rateClient(Request $request, $jobId)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $job = Auth::user()->assignedJobs()->findOrFail($jobId);

        if ($job->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes calificar trabajos completados'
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
            'rated_user' => $job->client_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Calificación enviada exitosamente',
            'rating' => $rating
        ]);
    }

    // Actualizar estado del trabajo (para el freelancer)
    public function updateJobStatus(Request $request, $jobId)
    {
        $validated = $request->validate([
            'status' => 'required|in:completed'
        ]);

        $job = Auth::user()->assignedJobs()->with(['client', 'assignedFreelancer'])->findOrFail($jobId);

        if ($job->status !== 'in-progress') {
            return response()->json([
                'success' => false,
                'message' => 'Este trabajo no está en progreso'
            ], 400);
        }

        // Cambiar a pending-approval en lugar de completed
        $job->update(['status' => 'pending-approval']);

        // Crear solicitud de completación
        \App\Models\JobCompletionRequest::create([
            'job_id' => $jobId,
            'submitted_at' => now(),
            'status' => 'pending'
        ]);

        // Notificar al cliente
        \App\Services\WorkspaceNotificationService::notifyCompletionRequest($job);

        return response()->json([
            'success' => true,
            'message' => 'Trabajo entregado. El cliente revisará tu entrega.',
            'job' => $job
        ]);
    }
}
