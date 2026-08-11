<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    /**
     * Retrieve a list of projects with optional pagination.
     */
    public function getProjects(array $filters = [], $search = ""): LengthAwarePaginator|Collection
    {
        $query = Project::query();

        // Optional filtering/sorting can be appended here if needed

        // Check if pagination is requested (e.g., ?per_page=5)
        if (!empty($search)) {
            $searchTerm = $search;

            $query->where(function ($q) use ($searchTerm) {
                $q->where('project_name', 'like', "%{$searchTerm}%")
                  ->orWhere('client_name', 'like', "%{$searchTerm}%");
            });
        }

        // if (isset($filters['per_page']) || request()->has('page')) {
        //     $perPage = $filters['per_page'] ?? 10;
        //     return $query->paginate($perPage);
        // }

        return $query->get();
    }

    /**
     * Retrieve a single project by its ID.
     */
    public function getProjectById(int|string $id): Project
    {
        return Project::findOrFail($id);
    }

    /**
     * Create a new project record.
     */
    public function createProject(array $data): Project
    {
        return Project::create($data);
    }

    /**
     * Update an existing project record.
     */
    public function updateProject(int|string $id, array $data): Project
    {
        $project = $this->getProjectById($id);
        $project->update($data);

        return $project;
    }

    /**
     * Delete a project record.
     */
    public function deleteProject(int|string $id): bool
    {
        $project = $this->getProjectById($id);
        return $project->delete();
    }
}