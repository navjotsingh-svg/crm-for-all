<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LeadCaptureFormRequest;
use App\Models\LeadCaptureForm;
use App\Services\LeadCaptureFormService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadCaptureFormController extends Controller
{
    public function index(Request $request, LeadCaptureFormService $forms): View
    {
        $query = LeadCaptureForm::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('lead_origin', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('active')) {
            $query->where('is_active', (int) $request->input('active') === 1);
        }

        $captureForms = $query->get();

        $stats = [
            'total' => LeadCaptureForm::count(),
            'active' => LeadCaptureForm::where('is_active', true)->count(),
            'submissions' => (int) LeadCaptureForm::sum('submissions_count'),
        ];

        return view('admin.capture-forms.index', compact('captureForms', 'stats'));
    }

    public function create(LeadCaptureFormService $forms): View
    {
        return view('admin.capture-forms.create', $forms->formOptions());
    }

    public function store(LeadCaptureFormRequest $request, LeadCaptureFormService $forms): RedirectResponse
    {
        $form = $forms->create($request->validated(), $request->file('logo'));

        return redirect()
            ->route('capture-forms.edit', $form)
            ->with('success', 'Capture form created. Copy the public link below.');
    }

    public function edit(LeadCaptureForm $captureForm, LeadCaptureFormService $forms): View
    {
        return view('admin.capture-forms.edit', array_merge(
            $forms->formOptions(),
            ['form' => $captureForm]
        ));
    }

    public function update(LeadCaptureFormRequest $request, LeadCaptureForm $captureForm, LeadCaptureFormService $forms): RedirectResponse
    {
        $forms->update($captureForm, $request->validated(), $request->file('logo'));

        return redirect()
            ->route('capture-forms.edit', $captureForm)
            ->with('success', 'Capture form updated.');
    }

    public function destroy(LeadCaptureForm $captureForm): RedirectResponse
    {
        $captureForm->delete();

        return redirect()
            ->route('capture-forms.index')
            ->with('success', 'Capture form deleted.');
    }
}
