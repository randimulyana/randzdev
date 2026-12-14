<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreModuleRequest;
use App\Http\Requests\UpdateModuleRequest;
use App\Models\LearningPath;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModuleController extends Controller
{
    /**
     * Display a listing of the modules for the given learning path.
     */
    public function index(Request $request, LearningPath $learningPath): View
    {
        Gate::authorize('viewAny', Module::class);

        if (! $request->user()->hasRole('admin') && $learningPath->created_by !== $request->user()->id) {
            abort(403);
        }

        $modules = $learningPath->modules()
            ->withCount([
                'lessons',
                'lessons as published_lessons_count' => fn ($query) => $query->published(),
            ])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $ungroupedLessonsCount = $learningPath->lessons()->whereNull('module_id')->count();

        return view('admin.modules.index', compact('learningPath', 'modules', 'ungroupedLessonsCount'));
    }

    /**
     * Show the form for creating a new module.
     */
    public function create(LearningPath $learningPath): View
    {
        Gate::authorize('create', [Module::class, $learningPath]);

        $defaultOrder = (int) ($learningPath->modules()->max('order') ?? 0) + 1;

        return view('admin.modules.create', compact('learningPath', 'defaultOrder'));
    }

    /**
     * Store a newly created module in storage.
     */
    public function store(StoreModuleRequest $request, LearningPath $learningPath): RedirectResponse
    {
        $data = $request->validated();
        $data['learning_path_id'] = $learningPath->id;
        $data['created_by'] = $request->user()->id;

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $learningPath->id);
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = $data['published_at'] ?? now();
        } elseif ($data['status'] === 'draft' && ! isset($data['published_at'])) {
            $data['published_at'] = null;
        }

        Module::create($data);

        return redirect()
            ->route('admin.learning-paths.modules.index', $learningPath)
            ->with('success', 'Module created successfully.');
    }

    /**
     * Show the form for editing the specified module.
     */
    public function edit(LearningPath $learningPath, Module $module): View
    {
        Gate::authorize('update', $module);

        return view('admin.modules.edit', compact('learningPath', 'module'));
    }

    /**
     * Update the specified module in storage.
     */
    public function update(UpdateModuleRequest $request, LearningPath $learningPath, Module $module): RedirectResponse
    {
        $data = $request->validated();
        $data['updated_by'] = $request->user()->id;

        if (empty($data['slug'])) {
            $data['slug'] = $module->slug;
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = $data['published_at'] ?? $module->published_at ?? now();
        } elseif ($data['status'] === 'draft' && ! isset($data['published_at'])) {
            $data['published_at'] = null;
        }

        $module->update($data);

        return redirect()
            ->route('admin.learning-paths.modules.index', $learningPath)
            ->with('success', 'Module updated successfully.');
    }

    /**
     * Remove the specified module from storage.
     */
    public function destroy(LearningPath $learningPath, Module $module): RedirectResponse
    {
        Gate::authorize('delete', $module);

        $module->lessons()->update(['module_id' => null]);
        $module->delete();

        return redirect()
            ->route('admin.learning-paths.modules.index', $learningPath)
            ->with('success', 'Module deleted successfully. Its lessons are now ungrouped.');
    }

    /**
     * Publish the specified module.
     */
    public function publish(LearningPath $learningPath, Module $module): RedirectResponse
    {
        Gate::authorize('publish', $module);

        $module->update([
            'status' => 'published',
            'published_at' => $module->published_at ?? now(),
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Module published successfully.');
    }

    /**
     * Unpublish the specified module.
     */
    public function unpublish(LearningPath $learningPath, Module $module): RedirectResponse
    {
        Gate::authorize('unpublish', $module);

        $module->update([
            'status' => 'draft',
            'published_at' => null,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Module unpublished successfully.');
    }

    /**
     * Move the specified module up in the sequence order.
     */
    public function moveUp(LearningPath $learningPath, Module $module): RedirectResponse
    {
        Gate::authorize('update', $module);

        $this->swapOrder($learningPath, $module, -1);

        return back()->with('success', 'Module moved up successfully.');
    }

    /**
     * Move the specified module down in the sequence order.
     */
    public function moveDown(LearningPath $learningPath, Module $module): RedirectResponse
    {
        Gate::authorize('update', $module);

        $this->swapOrder($learningPath, $module, 1);

        return back()->with('success', 'Module moved down successfully.');
    }

    /**
     * Generate a unique slug within the given learning path.
     */
    protected function generateUniqueSlug(string $title, int $learningPathId, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Module::where('learning_path_id', $learningPathId)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Swap the order of the target module with its adjacent module.
     */
    protected function swapOrder(LearningPath $learningPath, Module $targetModule, int $direction): void
    {
        $modules = $learningPath->modules()->orderBy('order', 'asc')->orderBy('id', 'asc')->get();

        $currentIndex = $modules->search(fn (Module $item): bool => $item->id === $targetModule->id);

        if ($currentIndex === false) {
            return;
        }

        $swapIndex = $currentIndex + $direction;

        if ($swapIndex < 0 || $swapIndex >= $modules->count()) {
            return;
        }

        $adjacentModule = $modules[$swapIndex];

        $targetOrder = $targetModule->order;
        $adjacentOrder = $adjacentModule->order;

        if ($targetOrder === $adjacentOrder) {
            if ($direction < 0) {
                $targetModule->updateQuietly(['order' => max(1, $adjacentOrder - 1)]);
            } else {
                $targetModule->updateQuietly(['order' => $adjacentOrder + 1]);
            }
        } else {
            $targetModule->updateQuietly(['order' => $adjacentOrder]);
            $adjacentModule->updateQuietly(['order' => $targetOrder]);
        }
    }
}
