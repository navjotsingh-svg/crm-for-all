<style>
.crm-form-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.25rem;
    padding: 0.35rem;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.crm-form-tabs .nav-link {
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.875rem;
    color: #64748b;
    padding: 0.55rem 1rem;
    border: none;
    transition: all 0.2s;
}

.crm-form-tabs .nav-link:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.crm-form-tabs .nav-link.active {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: #fff !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
}

.crm-form-tabs .nav-link i { margin-right: 0.35rem; }

.crm-form-section {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.35rem 1.5rem 0.5rem;
    margin-bottom: 1.25rem;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.crm-form-section-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.15rem;
    padding-bottom: 0.85rem;
    border-bottom: 1px solid #f1f5f9;
}

.crm-form-section-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.crm-form-section-icon.blue { background: #dbeafe; color: #2563eb; }
.crm-form-section-icon.green { background: #dcfce7; color: #16a34a; }
.crm-form-section-icon.amber { background: #fef3c7; color: #d97706; }
.crm-form-section-icon.violet { background: #ede9fe; color: #7c3aed; }
.crm-form-section-icon.slate { background: #f1f5f9; color: #475569; }

.crm-form-section-title {
    font-weight: 700;
    font-size: 1rem;
    color: #1e293b;
    margin: 0;
    line-height: 1.2;
}

.crm-form-section-desc {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
}

.crm-form-field label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 0.35rem;
}

.crm-form-field .form-control,
.crm-form-field .custom-select {
    border-radius: 10px;
    border-color: #e2e8f0;
    min-height: 42px;
    font-size: 0.9rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.crm-form-field .form-control:focus,
.crm-form-field .custom-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.crm-form-field textarea.form-control {
    min-height: auto;
}

.crm-form-actions {
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.15rem 1.5rem;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-top: 0.5rem;
}

.crm-form-actions .hint {
    font-size: 0.85rem;
    color: #64748b;
    margin: 0;
}

.crm-btn-save {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    border: none;
    border-radius: 12px;
    padding: 0.65rem 1.75rem;
    font-weight: 700;
    font-size: 0.95rem;
    box-shadow: 0 8px 24px rgba(37, 99, 235, 0.35);
    transition: transform 0.2s, box-shadow 0.2s;
}

.crm-btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(37, 99, 235, 0.4);
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
}

.crm-import-card {
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    background: linear-gradient(180deg, #fafbfc 0%, #fff 100%);
    transition: border-color 0.2s, background 0.2s;
}

.crm-import-card:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}

.crm-import-card .icon-wrap {
    width: 64px;
    height: 64px;
    margin: 0 auto 1rem;
    border-radius: 16px;
    background: #dbeafe;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.crm-import-card.paste .icon-wrap { background: #dcfce7; color: #16a34a; }

.crm-meta-link-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    border-radius: 16px;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border: 1px solid #bfdbfe;
    text-decoration: none !important;
    color: inherit;
    transition: transform 0.2s, box-shadow 0.2s;
}

.crm-meta-link-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(37, 99, 235, 0.15);
    color: inherit;
}

.crm-meta-link-card .fab { font-size: 2rem; color: #1877f2; }
</style>
