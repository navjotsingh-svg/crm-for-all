@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $notesStoreRoute = $isAdmin ? 'all-leads.notes.store' : 'leads.notes.store';
    $notesDestroyRoute = $isAdmin ? 'all-leads.notes.destroy' : 'leads.notes.destroy';
    $attachmentsStoreRoute = $isAdmin ? 'all-leads.attachments.store' : 'leads.attachments.store';
    $attachmentsDownloadRoute = $isAdmin ? 'all-leads.attachments.download' : 'leads.attachments.download';
    $attachmentsDestroyRoute = $isAdmin ? 'all-leads.attachments.destroy' : 'leads.attachments.destroy';
    $maxFiles = (int) config('lead_documents.max_files_per_upload', 10);
    $allowedMimes = config('lead_documents.allowed_mimes', []);
    $leadNotes = $lead->leadNotes ?? collect();
    $leadAttachments = $lead->attachments ?? collect();

    $fileIcon = function (?string $mime, string $name) {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (str_contains((string) $mime, 'pdf') || $ext === 'pdf') {
            return 'fas fa-file-pdf text-danger';
        }
        if (in_array($ext, ['doc', 'docx'], true)) {
            return 'fas fa-file-word text-primary';
        }
        if (in_array($ext, ['xls', 'xlsx', 'csv'], true)) {
            return 'fas fa-file-excel text-success';
        }
        if (in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true)) {
            return 'fas fa-file-image text-info';
        }
        if (in_array($ext, ['zip'], true)) {
            return 'fas fa-file-archive text-warning';
        }

        return 'fas fa-file-alt text-secondary';
    };
@endphp

<div class="crm-lead-documents" id="lead-documents">
    <div class="row">
        <div class="col-lg-6 mb-3" id="lead-notes-section">
            <div class="crm-panel crm-lead-doc-panel h-100">
                <div class="crm-lead-doc-head">
                    <div>
                        <h5 class="crm-lead-section-title mb-1">
                            <i class="fas fa-sticky-note text-warning mr-2"></i>Notes
                        </h5>
                        <p class="crm-lead-doc-sub mb-0">Add one or more notes — each is saved with date and author.</p>
                    </div>
                    <span class="crm-lead-doc-count">{{ $leadNotes->count() }}</span>
                </div>

                <form action="{{ route($notesStoreRoute, $lead->id) }}" method="POST" class="crm-lead-notes-form">
                    @csrf
                    <div class="crm-lead-notes-inputs" data-notes-inputs>
                        <div class="crm-lead-note-field">
                            <textarea name="notes[]" rows="2" class="form-control" placeholder="Add a note…" maxlength="10000"></textarea>
                        </div>
                    </div>
                    <div class="crm-lead-doc-form-actions">
                        <button type="button" class="btn btn-sm btn-light border js-add-note-field">
                            <i class="fas fa-plus mr-1"></i> Add another note
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-save mr-1"></i> Save notes
                        </button>
                    </div>
                </form>

                <div class="crm-lead-doc-list-wrap">
                    @forelse($leadNotes as $note)
                    <article class="crm-lead-note-item">
                        <div class="crm-lead-note-top">
                            <div>
                                <strong>{{ $note->author?->name ?? 'User' }}</strong>
                                <span class="crm-lead-note-time">{{ $note->created_at->format('M d, Y · g:i A') }}</span>
                            </div>
                            @if(auth()->user()->canManageAllLeads() || (int) $note->user_id === (int) auth()->id())
                            <form action="{{ route($notesDestroyRoute, [$lead->id, $note->id]) }}" method="POST"
                                onsubmit="return confirm('Remove this note?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="crm-lead-doc-delete" title="Remove note">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                        <p class="crm-lead-note-body mb-0">{{ $note->body }}</p>
                    </article>
                    @empty
                    <div class="crm-lead-doc-empty">
                        <i class="far fa-sticky-note"></i>
                        <span>No notes yet</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3" id="lead-attachments-section">
            <div class="crm-panel crm-lead-doc-panel h-100">
                <div class="crm-lead-doc-head">
                    <div>
                        <h5 class="crm-lead-section-title mb-1">
                            <i class="fas fa-paperclip text-primary mr-2"></i>Attachments
                        </h5>
                        <p class="crm-lead-doc-sub mb-0">Upload multiple documents (PDF, Word, Excel, images, ZIP).</p>
                    </div>
                    <span class="crm-lead-doc-count">{{ $leadAttachments->count() }}</span>
                </div>

                <form action="{{ route($attachmentsStoreRoute, $lead->id) }}" method="POST"
                    enctype="multipart/form-data" class="crm-lead-attach-form">
                    @csrf
                    <label class="crm-lead-attach-drop">
                        <input type="file" name="files[]" class="crm-lead-attach-input" multiple
                            accept="{{ collect($allowedMimes)->map(fn ($m) => '.'.$m)->join(',') }}">
                        <span class="crm-lead-attach-drop-inner">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <strong>Choose files</strong> or drag here
                            <small>Up to {{ $maxFiles }} files per upload</small>
                        </span>
                    </label>
                    <ul class="crm-lead-attach-pending list-unstyled mb-2" data-attach-pending hidden></ul>
                    <div class="crm-lead-doc-form-actions">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-paperclip mr-1"></i> Upload attachments
                        </button>
                    </div>
                </form>

                <div class="crm-lead-doc-list-wrap">
                    @forelse($leadAttachments as $attachment)
                    <article class="crm-lead-attach-item">
                        <span class="crm-lead-attach-icon">
                            <i class="{{ $fileIcon($attachment->mime_type, $attachment->original_name) }}"></i>
                        </span>
                        <div class="crm-lead-attach-main">
                            <a href="{{ route($attachmentsDownloadRoute, [$lead->id, $attachment->id]) }}"
                                class="crm-lead-attach-name">{{ $attachment->original_name }}</a>
                            <span class="crm-lead-attach-meta">
                                {{ $attachment->humanSize() }}
                                · {{ $attachment->created_at->format('M d, Y') }}
                                · {{ $attachment->uploader?->name ?? 'User' }}
                            </span>
                        </div>
                        <div class="crm-lead-attach-actions">
                            <a href="{{ route($attachmentsDownloadRoute, [$lead->id, $attachment->id]) }}"
                                class="btn btn-xs btn-outline-primary" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                            @if(auth()->user()->canManageAllLeads() || (int) $attachment->user_id === (int) auth()->id())
                            <form action="{{ route($attachmentsDestroyRoute, [$lead->id, $attachment->id]) }}" method="POST"
                                onsubmit="return confirm('Remove this attachment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="crm-lead-doc-delete" title="Remove file">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </article>
                    @empty
                    <div class="crm-lead-doc-empty">
                        <i class="far fa-folder-open"></i>
                        <span>No attachments</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-notes-inputs]').forEach(function (wrap) {
        var form = wrap.closest('form');
        var addBtn = form && form.querySelector('.js-add-note-field');
        if (!addBtn) return;

        addBtn.addEventListener('click', function () {
            var field = document.createElement('div');
            field.className = 'crm-lead-note-field';
            field.innerHTML = '<textarea name="notes[]" rows="2" class="form-control" placeholder="Add another note…" maxlength="10000"></textarea>'
                + '<button type="button" class="crm-lead-note-remove js-remove-note-field" title="Remove field">&times;</button>';
            wrap.appendChild(field);
            field.querySelector('textarea').focus();
        });

        wrap.addEventListener('click', function (e) {
            if (!e.target.classList.contains('js-remove-note-field')) return;
            var fields = wrap.querySelectorAll('.crm-lead-note-field');
            if (fields.length <= 1) {
                e.target.closest('.crm-lead-note-field').querySelector('textarea').value = '';
                return;
            }
            e.target.closest('.crm-lead-note-field').remove();
        });
    });

    document.querySelectorAll('.crm-lead-attach-input').forEach(function (input) {
        var pending = input.closest('form').querySelector('[data-attach-pending]');
        if (!pending) return;

        input.addEventListener('change', function () {
            pending.innerHTML = '';
            if (!input.files || !input.files.length) {
                pending.hidden = true;
                return;
            }
            Array.from(input.files).forEach(function (file) {
                var li = document.createElement('li');
                li.textContent = file.name;
                pending.appendChild(li);
            });
            pending.hidden = false;
        });
    });
});
</script>
@endonce
