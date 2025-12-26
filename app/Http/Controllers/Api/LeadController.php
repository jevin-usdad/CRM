<?php

namespace App\Http\Controllers\Api;

use App\Models\Lead;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LeadAssignment;

class LeadController extends Controller
{
    protected $statusMap = [
        'closed' => 0,
        'open' => 1,
        'in_progress' => 2,
    ];

    protected $statusReverseMap = [
        0 => 'closed',
        1 => 'open',
        2 => 'in_progress',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $roles = $user->roles->pluck('name');

        if ($roles->intersect(['Admin', 'Manager'])->isNotEmpty()) {
            $leads = Lead::all();
        } else {
            $leads = Lead::whereHas('assignments', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('is_active', true);
            })->get();
        }

        return response()->json($leads);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Lead::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'status' => 'nullable|in:open,in_progress,closed',
        ]);

        if (isset($validated['status'])) {
            $validated['status'] = $this->statusMap[$validated['status']];
        } else {
            $validated['status'] = $this->statusMap['open'];
        }

        $lead = Lead::create($validated);

        ActivityLog::create([
            'lead_id' => $lead->id,
            'action' => 'created',
            'description' => 'Lead created',
            'performed_by' => $request->user()->id,
        ]);

        return response()->json($lead, 201);
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email',
            'phone' => 'sometimes|string',
            'status' => 'sometimes|in:open,in_progress,closed',
        ]);

        if (
            isset($validated['status']) &&
            $validated['status'] === 'closed' &&
            $request->user()->roles->contains('name', 'Sales')
        ) {
            return response()->json(['message' => 'Sales users cannot close leads'], 403);
        }

        if (isset($validated['status'])) {
            $validated['status'] = $this->statusMap[$validated['status']];
        }

        $lead->update($validated);

        ActivityLog::create([
            'lead_id' => $lead->id,
            'action' => 'updated',
            'description' => 'Lead updated',
            'performed_by' => $request->user()->id,
        ]);

        $lead->load([
            'assignments' => function ($q) {
                $q->where('is_active', true)
                    ->with('user:id,name');
            }
        ]);

        $lead->status = $this->statusReverseMap[$lead->status];

        return response()->json([
            'lead' => $lead,
            'roles' => $request->user()->roles->pluck('name'),
        ]);
    }



    public function destroy(Request $request, Lead $lead)
    {
        $lead->delete();

        ActivityLog::create([
            'lead_id' => $lead->id,
            'action' => 'deleted',
            'description' => 'Lead soft deleted',
            'performed_by' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Lead deleted successfully']);
    }

    public function assign(Request $request, Lead $lead)
    {
        $this->authorize('assign', $lead);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $lead->assignments()->where('is_active', true)->update(['is_active' => false]);

        $assignment = LeadAssignment::create([
            'lead_id' => $lead->id,
            'user_id' => $validated['user_id'],
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        ActivityLog::create([
            'lead_id' => $lead->id,
            'action' => 'assigned',
            'description' => "Lead assigned to user ID {$validated['user_id']}",
            'performed_by' => $request->user()->id,
        ]);

        return response()->json($assignment, 201);
    }



    public function timeline(Lead $lead)
    {
        $logs = $lead->activityLogs()->with('performer:id,name')->orderBy('created_at', 'desc')->get();

        return response()->json($logs);
    }
}
