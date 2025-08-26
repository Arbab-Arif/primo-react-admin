<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PropertyCategoryRequest;
use App\Http\Resources\PropertyCategoryResource;
use App\Models\PropertyCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class PropertyCategoryController extends AdminController
{
    public function index(Request $request): Response
    {
        try {
            $query = PropertyCategory::query();

            // Search functionality
            if ($request->filled('search')) {
                $searchTerm = $request->get('search');
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('slug', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('icon', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Sorting functionality
            $sortField = $request->get('sort', 'name');
            $sortDirection = $request->get('direction', 'asc');

            $allowedSorts = ['name', 'slug', 'icon', 'sort_order', 'is_active', 'created_at'];
            if (in_array($sortField, $allowedSorts)) {
                $query->orderBy($sortField, $sortDirection);
            }

            // Add default sort_order as secondary sort if not primary sort
            if ($sortField !== 'sort_order') {
                $query->orderBy('sort_order', 'asc');
            }

            // Per page functionality
            $perPage = (int)$request->get('per_page', 10);
            $allowedPerPage = [5, 10, 25, 50, 100];
            if (!in_array($perPage, $allowedPerPage)) {
                $perPage = 10;
            }

            $propertyCategories = $query->paginate($perPage);

            // Create paginated response with resource collection
            $paginatedResponse = $propertyCategories->toArray();
            $paginatedResponse['data'] = PropertyCategoryResource::collection($propertyCategories)->toArray(request());

            return Inertia::render('Admin/PropertyCategories/Index', [
                'propertyCategories' => $paginatedResponse,
                'filters' => [
                    'search' => $request->get('search'),
                    'sort' => $sortField,
                    'direction' => $sortDirection,
                    'per_page' => (string)$perPage,
                ]
            ]);
        } catch (\Exception $e) {
            return Inertia::render('Admin/PropertyCategories/Index', [
                'propertyCategories' => ['data' => [], 'total' => 0],
                'error' => $e->getMessage()
            ]);
        }
    }

    public function create(): Response
    {
        return Inertia::render('Admin/PropertyCategories/Create');
    }

    public function store(PropertyCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        PropertyCategory::create($data);

        return redirect()
            ->route('admin.property-categories.index')
            ->with('success', 'Property category created successfully.');
    }

    public function show(PropertyCategory $propertyCategory): Response
    {
        $propertyCategoryData = new PropertyCategoryResource($propertyCategory);

        return Inertia::render('Admin/PropertyCategories/Show', [
            'propertyCategory' => $propertyCategoryData->toArray(request()),
        ]);
    }

    public function edit(PropertyCategory $propertyCategory): Response
    {
        $propertyCategoryData = new PropertyCategoryResource($propertyCategory);

        return Inertia::render('Admin/PropertyCategories/Edit', [
            'propertyCategory' => $propertyCategoryData->toArray(request()),
        ]);
    }

    public function update(PropertyCategoryRequest $request, PropertyCategory $propertyCategory): RedirectResponse
    {
        $validatedData = $request->validated();

        $propertyCategory->update($validatedData);

        return redirect()
            ->route('admin.property-categories.index')
            ->with('success', 'Property category updated successfully.');
    }

    public function destroy(PropertyCategory $propertyCategory): RedirectResponse
    {
        $propertyCategory->delete();

        return redirect()
            ->route('admin.property-categories.index')
            ->with('success', 'Property category deleted successfully.');
    }

    public function export(): HttpResponse
    {
        try {
            $propertyCategories = PropertyCategory::query()->ordered()->get();

            $csvData = [];
            $csvData[] = ['Name', 'Slug', 'Icon', 'Sort Order', 'Is Active'];

            foreach ($propertyCategories as $propertyCategory) {
                $csvData[] = [
                    $propertyCategory->name,
                    $propertyCategory->slug,
                    $propertyCategory->icon,
                    $propertyCategory->sort_order,
                    $propertyCategory->is_active ? 'Yes' : 'No',
                ];
            }

            $filename = 'property_categories_' . date('Y-m-d_H-i-s') . '.csv';

            $output = fopen('php://output', 'w');
            ob_start();

            foreach ($csvData as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
            $csvContent = ob_get_clean();

            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.property-categories.index')
                ->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        try {
            $file = $request->file('file');
            $csvData = array_map('str_getcsv', file($file->getPathname()));
            $header = array_shift($csvData); // Remove header row

            $imported = 0;
            $errors = [];

            foreach ($csvData as $index => $row) {
                if (count($row) < 2) {
                    $errors[] = "Row " . ($index + 2) . ": Insufficient columns";
                    continue;
                }

                try {
                    // Check if property category already exists
                    if (PropertyCategory::where('name', $row[0])->exists()) {
                        $errors[] = "Row " . ($index + 2) . ": Property category '{$row[0]}' already exists";
                        continue;
                    }

                    PropertyCategory::create([
                        'name' => $row[0],
                        'slug' => $row[1] ?: \Str::slug($row[0]),
                        'icon' => $row[2] ?? null,
                        'sort_order' => intval($row[3] ?? 0),
                        'is_active' => strtolower($row[4] ?? 'yes') === 'yes',
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Successfully imported {$imported} property categories.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode('; ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= " and " . (count($errors) - 3) . " more...";
                }
            }

            return redirect()
                ->route('admin.property-categories.index')
                ->with($imported > 0 ? 'success' : 'error', $message);

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.property-categories.index')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}