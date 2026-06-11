<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectShareController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::query()
            ->where('staus', 1)
            ->where('public_enabled', true)
            ->orderBy('name');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%');
            });
        }

        $projects = $query->get();

        $isAdmin = auth()->user()->role === 'admin';

        return view('projects.share-links', [
            'projects' => $projects,
            'isAdmin' => $isAdmin,
            'propertyLinksRoute' => $isAdmin ? 'property-links.index' : 'staff.property-links.index',
        ]);
    }
}
