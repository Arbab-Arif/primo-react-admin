<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Direction;
use App\Http\Requests\LanguageRequest;
use App\Http\Resources\LanguageResource;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class LanguageController extends AdminController
{

    public function index(Request $request): Response
    {
        try {
            $query = Language::query();

            // Search functionality
            if ($request->filled('search')) {
                $searchTerm = $request->get('search');
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('code', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('native_name', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Sorting functionality
            $sortField = $request->get('sort', 'name');
            $sortDirection = $request->get('direction', 'asc');

            $allowedSorts = ['code', 'name', 'native_name', 'direction', 'is_active', 'is_default', 'sort_order', 'created_at'];
            if (in_array($sortField, $allowedSorts)) {
                if ($sortField === 'direction') {
                    // Special handling for direction enum
                    $query->orderByRaw("direction {$sortDirection}");
                } else {
                    $query->orderBy($sortField, $sortDirection);
                }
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

            $languages = $query->paginate($perPage);

            // Create paginated response with resource collection
            $paginatedResponse = $languages->toArray();
            $paginatedResponse['data'] = LanguageResource::collection($languages)->toArray(request());

            return Inertia::render('Admin/Languages/Index', [
                'languages'  => $paginatedResponse,
                'directions' => collect(Direction::cases())->map(fn($direction) => [
                    'value' => $direction->value,
                    'label' => $direction->label(),
                ]),
                'filters'    => [
                    'search'    => $request->get('search'),
                    'sort'      => $sortField,
                    'direction' => $sortDirection,
                    'per_page'  => (string)$perPage,
                ]
            ]);
        } catch (\Exception $e) {
            return Inertia::render('Admin/Languages/Index', [
                'languages'  => ['data' => [], 'total' => 0],
                'directions' => [],
                'error'      => $e->getMessage()
            ]);
        }
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Languages/Create', [
            'directions' => collect(Direction::cases())->map(fn($direction) => [
                'value' => $direction->value,
                'label' => $direction->label(),
            ]),
        ]);
    }

    public function store(LanguageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle flag upload
        if ($request->hasFile('flag')) {
            $data['flag'] = (new Language())->saveFileAndGetName($request->file('flag'));
        }

        $language = Language::create($data);

        return redirect()
            ->route('admin.languages.index')
            ->with('success', 'Language created successfully.');
    }

    public function show(Language $language): Response
    {
        $languageData = new LanguageResource($language);

        return Inertia::render('Admin/Languages/Show', [
            'language' => $languageData->toArray(request()),
        ]);
    }

    public function edit(Language $language): Response
    {
        $languageData = new LanguageResource($language);

        return Inertia::render('Admin/Languages/Edit', [
            'language'   => $languageData->toArray(request()),
            'directions' => collect(Direction::cases())->map(fn($direction) => [
                'value' => $direction->value,
                'label' => $direction->label(),
            ]),
        ]);
    }

    public function update(LanguageRequest $request, Language $language): RedirectResponse
    {
        $validatedData = $request->validated();

        // Handle flag upload
        if ($request->hasFile('flag')) {
            $validatedData['flag'] = $language->updateFileAndGetName($request->file('flag'), $language->flag);
        }

        // If is_default is true, set all other languages to not default
        if ($validatedData['is_default'] ?? false) {
            Language::where('id', '!=', $language->id)->update(['is_default' => false]);
        }

        // Prevent removing default status from current default language
        if ($language->is_default && !($validatedData['is_default'] ?? false)) {
            return redirect()
                ->route('admin.languages.index')
                ->with('error', 'Cannot remove default status from the default language. Set another language as default first.');
        }

        // Prevent deactivating default language
        if ($language->is_default && !($validatedData['is_active'] ?? true)) {
            return redirect()
                ->route('admin.languages.index')
                ->with('error', 'Cannot deactivate the default language.');
        }

        $language->update($validatedData);

        return redirect()
            ->route('admin.languages.index')
            ->with('success', 'Language updated successfully.');
    }

    public function destroy(Language $language): RedirectResponse
    {
        // Prevent deleting default language
        if ($language->is_default) {
            return redirect()
                ->route('admin.languages.index')
                ->with('error', 'Cannot delete the default language.');
        }

        // Delete flag file if exists
        if ($language->flag) {
            $language->deleteFile($language->flag);
        }

        $language->delete();

        return redirect()
            ->route('admin.languages.index')
            ->with('success', 'Language deleted successfully.');
    }

    public function export(): HttpResponse
    {
        try {
            $languages = Language::query()->ordered()->get();

            $csvData = [];
            $csvData[] = ['Code', 'Name', 'Native Name', 'Direction', 'Is Default', 'Is Active', 'Sort Order'];

            foreach ($languages as $language) {
                $csvData[] = [
                    $language->code,
                    $language->name,
                    $language->native_name,
                    $language->direction->value,
                    $language->is_default ? 'Yes' : 'No',
                    $language->is_active ? 'Yes' : 'No',
                    $language->sort_order
                ];
            }

            $filename = 'languages_' . date('Y-m-d_H-i-s') . '.csv';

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
                ->route('admin.languages.index')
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
                if (count($row) < 4) {
                    $errors[] = "Row " . ($index + 2) . ": Insufficient columns";
                    continue;
                }

                try {
                    // Check if language already exists
                    if (Language::where('code', $row[0])->exists()) {
                        $errors[] = "Row " . ($index + 2) . ": Language code '{$row[0]}' already exists";
                        continue;
                    }

                    // Validate direction
                    $direction = Direction::tryFrom($row[3] ?? 'ltr') ?: Direction::LTR;

                    Language::create([
                        'code'         => $row[0],
                        'name'         => $row[1],
                        'native_name'  => $row[2],
                        'direction'    => $direction,
                        'is_default'   => strtolower($row[4] ?? 'no') === 'yes',
                        'is_active'    => strtolower($row[5] ?? 'yes') === 'yes',
                        'sort_order'   => intval($row[6] ?? 0)
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Successfully imported {$imported} languages.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode('; ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= " and " . (count($errors) - 3) . " more...";
                }
            }

            return redirect()
                ->route('admin.languages.index')
                ->with($imported > 0 ? 'success' : 'error', $message);

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.languages.index')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}
