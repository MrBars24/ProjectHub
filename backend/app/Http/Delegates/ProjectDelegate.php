<?php

namespace App\Http\Delegates;

use App\Services\ProjectService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectDelegate
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    /**
     * Delegate fetching projects and formatting the response structure.
     */
    public function handleGetProjects(array $filters, $search): array
    {
        $projects = $this->projectService->getProjects($filters, $search);

        // Handle structural formatting differently depending on whether it's paginated
        if ($projects instanceof LengthAwarePaginator) {
            return [
                'status' => 'success',
                'message' => 'Projects retrieved successfully with pagination',
                'data' => $projects->items(),
                'pagination' => [
                    'total' => $projects->total(),
                    'per_page' => $projects->perPage(),
                    'current_page' => $projects->currentPage(),
                    'last_page' => $projects->lastPage(),
                    'from' => $projects->firstItem(),
                    'to' => $projects->lastItem(),
                ],
            ];
        }

        return [
            'status' => 'success',
            'message' => 'Projects retrieved successfully',
            'data' => $projects,
        ];
    }

    /**
     * Delegate fetching a single project and formatting the response structure.
     */
    public function handleGetProjectById(int|string $id): array
    {
        $project = $this->projectService->getProjectById($id);

        return [
            'status' => 'success',
            'message' => 'Project retrieved successfully',
            'data' => $project,
        ];
    }

    /**
     * Delegate creating a project and formatting response.
     */
    public function handleCreateProject(array $data): array
    {
        $project = $this->projectService->createProject($data);

        return [
            'status' => 'success',
            'message' => 'Project created successfully',
            'data' => $project,
        ];
    }

    /**
     * Delegate updating a project and formatting response.
     */
    public function handleUpdateProject(int|string $id, array $data): array
    {
        $project = $this->projectService->updateProject($id, $data);

        return [
            'status' => 'success',
            'message' => 'Project updated successfully',
            'data' => $project,
        ];
    }

    /**
     * Delegate deleting a project and formatting response.
     */
    public function handleDeleteProject(int|string $id): array
    {
        $this->projectService->deleteProject($id);

        return [
            'status' => 'success',
            'message' => 'Project deleted successfully',
            'data' => null,
        ];
    }
}