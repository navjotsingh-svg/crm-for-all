<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadCall;
use App\Models\SiteVisit;
use App\Support\LeadAuthorization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadActivityController extends Controller
{
    public function storeCall(Request $request, $leadId): RedirectResponse
    {
        $lead = $this->findLead($leadId);
        $this->authorizeLead($lead);

        $request->validate([
            'call_type' => 'required|in:outbound,inbound,whatsapp',
            'duration_minutes' => 'nullable|integer|min:0',
            'outcome' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'called_at' => 'nullable|date',
        ]);

        LeadCall::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'company_id' => $lead->company_id ?? auth()->user()->company_id,
            'call_type' => $request->call_type,
            'duration_minutes' => $request->duration_minutes,
            'outcome' => $request->outcome,
            'notes' => $request->notes,
            'called_at' => $request->called_at ?? now(),
        ]);

        $redirect = $this->backToLead($lead)->with('success', 'Call logged successfully.');

        if (! $lead->isInDataPool()) {
            return $redirect->with('prompt_follow_up', true);
        }

        return $redirect;
    }

    public function logWhatsapp($leadId): RedirectResponse
    {
        $lead = $this->findLead($leadId);
        $this->authorizeLead($lead);
        $this->rejectDataPoolLead($lead);

        LeadCall::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'company_id' => $lead->company_id ?? auth()->user()->company_id,
            'call_type' => 'whatsapp',
            'outcome' => 'whatsapp',
            'called_at' => now(),
        ]);

        return $this->backToLead($lead)->with('success', 'WhatsApp contact logged.');
    }

    public function logEmail($leadId): RedirectResponse
    {
        $lead = $this->findLead($leadId);
        $this->authorizeLead($lead);
        $this->rejectDataPoolLead($lead);

        LeadCall::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'company_id' => $lead->company_id ?? auth()->user()->company_id,
            'call_type' => 'email',
            'outcome' => 'email',
            'called_at' => now(),
        ]);

        return $this->backToLead($lead)->with('success', 'Email contact logged.');
    }

    public function storeVisit(Request $request, $leadId): RedirectResponse
    {
        $lead = $this->findLead($leadId);
        $this->authorizeLead($lead);
        $this->rejectDataPoolLead($lead);

        $request->validate([
            'visit_date' => 'required|date',
            'visit_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        SiteVisit::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'company_id' => $lead->company_id ?? auth()->user()->company_id,
            'visit_date' => $request->visit_date,
            'visit_time' => $request->visit_time,
            'location' => $request->location ?? $lead->location,
            'status' => $request->status,
            'notes' => $request->notes,
            'completed_at' => $request->status === 'completed' ? now() : null,
        ]);

        return $this->backToLead($lead)->with('success', 'Site visit saved.');
    }

    public function updateVisit(Request $request, SiteVisit $visit): RedirectResponse
    {
        $visit->load('lead');
        $this->authorizeLead($visit->lead);
        $this->authorizeVisit($visit);

        $request->validate([
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string|max:5000',
        ]);

        $visit->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'completed_at' => $request->status === 'completed'
                ? ($visit->completed_at ?? now())
                : null,
        ]);

        return redirect()->back()->with('success', 'Site visit updated.');
    }

    public function completeVisit(Request $request, SiteVisit $visit): RedirectResponse
    {
        $request->merge([
            'status' => 'completed',
            'notes' => $request->input('notes', $visit->notes ?? ''),
        ]);

        return $this->updateVisit($request, $visit);
    }

    private function findLead($id): Lead
    {
        return Lead::with('dumpLead')->findOrFail($id);
    }

    private function rejectDataPoolLead(Lead $lead): void
    {
        if ($lead->isInDataPool()) {
            abort(403, 'This action is not available for data pool leads. Convert to active leads first.');
        }
    }

    private function authorizeLead(Lead $lead): void
    {
        LeadAuthorization::ensureCanAccess(auth()->user(), $lead);
    }

    private function authorizeVisit(SiteVisit $visit): void
    {
        $user = auth()->user();

        if ($user->canManageAllLeads()) {
            return;
        }

        if ($visit->user_id === $user->id) {
            return;
        }

        abort(403);
    }

    private function backToLead(Lead $lead): RedirectResponse
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('all-leads.show', $lead->id);
        }

        return redirect()->route('leads.show', $lead->id);
    }
}
