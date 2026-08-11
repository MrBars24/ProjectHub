<?php

namespace App\Http\Controllers;

use App\Http\Delegates\ProjectDelegate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\ProjectRequest;

class ProjectController extends Controller
{
    protected ProjectDelegate $projectDelegate;

    public function __construct(ProjectDelegate $projectDelegate)
    {
        $this->projectDelegate = $projectDelegate;
    }

    /**
     * Handle the incoming request to fetch project list.
     */
    public function index(Request $request): JsonResponse
    {
        // Extract optional parameters like per_page
        $filters = $request->only(['per_page']);
        $search = $request->search;

        $response = $this->projectDelegate->handleGetProjects($filters, $search);

        return response()->json($response, 200);
    }

    /**
     * Display the specified project.
     */
    public function show(int|string $id): JsonResponse
    {
        $response = $this->projectDelegate->handleGetProjectById($id);

        return response()->json($response, 200);
    }

    /**
     * Store a newly created project.
     */
    public function store(ProjectRequest $request): JsonResponse
    {
        $response = $this->projectDelegate->handleCreateProject($request->validated());

        return response()->json($response, 201);
    }

    /**
     * Update the specified project.
     */
    public function update(ProjectRequest $request, int|string $id): JsonResponse
    {
        $response = $this->projectDelegate->handleUpdateProject($id, $request->validated());

        return response()->json($response, 200);
    }

    /**
     * Remove the specified project.
     */
    public function destroy(int|string $id): JsonResponse
    {
        $response = $this->projectDelegate->handleDeleteProject($id);

        return response()->json($response, 200);
    }
}
