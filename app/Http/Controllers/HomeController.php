<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::approved()
            ->with('category')
            ->withCount('proposals')
            ->latest('approved_at')
            ->take(6)
            ->get();

        $categories = Category::withCount(['projects' => fn ($q) => $q->approved()])
            ->orderBy('name')
            ->get();

        $stats = [
            'projects' => Project::whereIn('status', [Project::APPROVED, Project::IN_PROGRESS, Project::COMPLETED])->count(),
            'completed' => Project::where('status', Project::COMPLETED)->count(),
            'freelancers' => User::where('role', User::ROLE_FREELANCER)->where('is_active', true)->count(),
            'clients' => User::where('role', User::ROLE_CLIENT)->where('is_active', true)->count(),
        ];

        return view('home', compact('projects', 'categories', 'stats'));
    }
}