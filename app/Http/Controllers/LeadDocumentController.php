<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadAttachment;
use App\Models\LeadNote;
use App\Support\LeadAttachmentStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadDocumentController extends Controller
{
    public function storeNotes(Request $request, Lead $lead): RedirectResponse
    {
        $this->authorizeLead($lead);

        $validated = $request->validate([
            'notes' => ['required', 'array', 'min:1'],
            'notes.*' => ['nullable', 'string', 'max:10000'],
        ]);

        $bodies = collect($validated['notes'])
            ->map(fn ($note) => trim((string) $note))
            ->filter()
            ->values();

        if ($bodies->isEmpty()) {
            return $this->backToLead($lead)->with('error', 'Add at least one note.');
        }

        foreach ($bodies as $body) {
            LeadNote::create([
                'lead_id' => $lead->id,
                'company_id' => $lead->company_id ?? auth()->user()->company_id,
                'user_id' => auth()->id(),
                'body' => $body,
            ]);
        }

        $count = $bodies->count();

        return $this->backToLead($lead)->with(
            'success',
            $count === 1 ? 'Note added.' : "{$count} notes added."
        );
    }

    public function destroyNote(Lead $lead, LeadNote $note): RedirectResponse
    {
        $this->authorizeLead($lead);
        $this->ensureNoteBelongsToLead($lead, $note);
        $this->authorizeNoteDelete($note);

        $note->delete();

        return $this->backToLead($lead)->with('success', 'Note removed.');
    }

    public function storeAttachments(Request $request, Lead $lead): RedirectResponse
    {
        $this->authorizeLead($lead);

        $maxFiles = (int) config('lead_documents.max_files_per_upload', 10);
        $maxKb = (int) config('lead_documents.max_file_size_kb', 10240);
        $mimes = implode(',', config('lead_documents.allowed_mimes', []));

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:'.$maxFiles],
            'files.*' => ['file', 'max:'.$maxKb, 'mimes:'.$mimes],
        ]);

        $uploaded = 0;
        foreach ($validated['files'] as $file) {
            $path = LeadAttachmentStorage::store($lead, $file);

            LeadAttachment::create([
                'lead_id' => $lead->id,
                'company_id' => $lead->company_id ?? auth()->user()->company_id,
                'user_id' => auth()->id(),
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);

            $uploaded++;
        }

        return $this->backToLead($lead)->with(
            'success',
            $uploaded === 1 ? 'File attached.' : "{$uploaded} files attached."
        );
    }

    public function downloadAttachment(Lead $lead, LeadAttachment $attachment): StreamedResponse
    {
        $this->authorizeLead($lead);
        $this->ensureAttachmentBelongsToLead($lead, $attachment);

        $disk = Storage::disk(LeadAttachmentStorage::DISK);
        if (! $disk->exists($attachment->file_path)) {
            abort(404, 'File not found.');
        }

        return $disk->download($attachment->file_path, $attachment->original_name);
    }

    public function destroyAttachment(Lead $lead, LeadAttachment $attachment): RedirectResponse
    {
        $this->authorizeLead($lead);
        $this->ensureAttachmentBelongsToLead($lead, $attachment);
        $this->authorizeAttachmentDelete($attachment);

        $attachment->delete();

        return $this->backToLead($lead)->with('success', 'Attachment removed.');
    }

    private function authorizeLead(Lead $lead): void
    {
        $user = auth()->user();

        if ($user->canManageAllLeads()) {
            if ($lead->company_id && $user->company_id && (int) $lead->company_id !== (int) $user->company_id) {
                abort(403);
            }

            return;
        }

        if ((int) $lead->user_id === (int) $user->id) {
            return;
        }

        abort(403);
    }

    private function authorizeNoteDelete(LeadNote $note): void
    {
        $user = auth()->user();

        if ($user->canManageAllLeads() || (int) $note->user_id === (int) $user->id) {
            return;
        }

        abort(403);
    }

    private function authorizeAttachmentDelete(LeadAttachment $attachment): void
    {
        $user = auth()->user();

        if ($user->canManageAllLeads() || (int) $attachment->user_id === (int) $user->id) {
            return;
        }

        abort(403);
    }

    private function ensureNoteBelongsToLead(Lead $lead, LeadNote $note): void
    {
        if ((int) $note->lead_id !== (int) $lead->id) {
            abort(404);
        }
    }

    private function ensureAttachmentBelongsToLead(Lead $lead, LeadAttachment $attachment): void
    {
        if ((int) $attachment->lead_id !== (int) $lead->id) {
            abort(404);
        }
    }

    private function backToLead(Lead $lead): RedirectResponse
    {
        $fragment = '#lead-documents';

        if (auth()->user()->role === 'admin') {
            return redirect()->route('all-leads.show', $lead->id)->withFragment($fragment);
        }

        return redirect()->route('leads.show', $lead->id)->withFragment($fragment);
    }
}
