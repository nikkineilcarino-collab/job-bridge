<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\SupportMessage;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function index(Request $request)
    {
        $disputes = Dispute::with('reporter')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 15));

        $supportMessages = SupportMessage::with('user')
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'support_page');

        if ($request->routeIs('admin.disputes')) {
            return view('admin.disputes', compact('disputes', 'supportMessages'));
        }

        return response()->json($disputes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reported_by' => ['required', 'exists:users,id'],
            'reporter_role' => ['nullable', 'string', 'max:255'],
            'target_type' => ['required', 'string', 'max:255'],
            'target_id' => ['required', 'integer'],
            'type' => ['required', 'in:profile,job,application,interview,other'],
            'description' => ['nullable', 'string'],
        ]);

        $data['status'] = 'open';

        $dispute = Dispute::create($data);

        return $this->respond($request, $dispute->load('reporter'), 'Dispute filed.', 201);
    }

    public function show(Dispute $dispute)
    {
        return response()->json($dispute->load('reporter'));
    }

    public function update(Request $request, Dispute $dispute)
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:open,investigating,resolved,dismissed'],
            'resolution_notes' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $dispute->update($data);

        return $this->respond($request, $dispute->fresh('reporter'), 'Dispute updated.');
    }

    public function destroy(Request $request, Dispute $dispute)
    {
        $dispute->delete();

        return $this->respond($request, [], 'Dispute deleted.');
    }

    public function resolve(Request $request, Dispute $dispute)
    {
        $data = $request->validate([
            'resolution_notes' => ['required', 'string'],
        ]);

        $dispute->update([
            'status' => 'resolved',
            'resolution_notes' => $data['resolution_notes'],
        ]);

        return $this->respond($request, $dispute->fresh('reporter'), 'Dispute resolved.');
    }
}
