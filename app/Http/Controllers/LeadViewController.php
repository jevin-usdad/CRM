<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class LeadViewController extends Controller
{
    public function index()
    {
        return view('leads.index');
    }

    public function datatable(Request $request)
    {
        $user = $request->user();
        $roles = $user->roles->pluck('name');

        if ($roles->contains('Admin') || $roles->contains('Manager')) {
            $query = Lead::query();
        } else {
            $query = Lead::whereHas('assignments', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('is_active', true);
            });
        }

        return DataTables::of($query)
            ->editColumn('status', function ($lead) {
                return match ($lead->status) {
                    0 => '<span class="badge bg-danger">Closed</span>',
                    1 => '<span class="badge bg-success">Open</span>',
                    2 => '<span class="badge bg-warning text-dark">In Progress</span>',
                    default => '<span class="badge bg-secondary">Unknown</span>',
                };
            })
            ->addColumn('actions', function ($lead) use ($roles) {

                $buttons = '
                    <button class="btn btn-sm btn-info" onclick="showTimeline(' . $lead->id . ')">Timeline</button>
                ';

                if ($roles->contains('Admin') || $roles->contains('Manager')) {
                    $buttons = '
                        <button class="btn btn-sm btn-primary" onclick="editLead(' . $lead->id . ')">Edit</button>
                        <button class="btn btn-sm btn-info" onclick="showTimeline(' . $lead->id . ')">Timeline</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteLead(' . $lead->id . ')">Delete</button>
                        <button class="btn btn-sm btn-warning" onclick="openAssignModal(' . $lead->id . ')">Assign</button>
                    ';
                }

                return $buttons;
            })

            ->rawColumns(['status', 'actions'])
            ->make(true);
    }
}
