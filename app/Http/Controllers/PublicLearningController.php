<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\Lesson;
use App\Models\Module;
use App\Support\Markdown;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PublicLearningController extends Controller
{
    /**
     * Display a listing of published learning paths.
     */
    public function index(Request $request): View
    {
        $learningPaths = LearningPath::query()
            ->published()
            ->withCount([
                'lessons' => fn ($query) => $query->published(),
            ])
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('learn.index', compact('learningPaths'));
    }

    /**
     * Display the specified published learning path and its published curriculum.
     */
    public function show(string $slug): View
    {
        $learningPath = LearningPath::query()
            ->published()
            ->where('slug', $slug)
            ->with([
                'lessons' => function ($query) {
                    $query->published()
                        ->orderBy('order', 'asc')
                        ->orderBy('id', 'asc');
                },
            ])
            ->firstOrFail();

        $firstLesson = $learningPath->lessons->first();

        $totalReadingMinutes = $learningPath->lessons->sum(
            fn (Lesson $lesson): int => Markdown::readingMinutes($lesson->content)
        );

        $moduleGroups = $this->publishedModuleGroups($learningPath);
        $ungroupedLessons = $this->ungroupedLessons($learningPath->lessons, $moduleGroups);

        $lessonPositions = $learningPath->lessons
            ->values()
            ->mapWithKeys(fn (Lesson $lesson, int $index): array => [$lesson->id => $index + 1]);

        return view('learn.show', compact(
            'learningPath',
            'firstLesson',
            'totalReadingMinutes',
            'moduleGroups',
            'ungroupedLessons',
            'lessonPositions',
        ));
    }

    /**
     * Display the specified published lesson within the published learning path.
     */
    public function lesson(string $learningPathSlug, string $lessonSlug): View
    {
        $learningPath = LearningPath::query()
            ->published()
            ->where('slug', $learningPathSlug)
            ->firstOrFail();

        $lesson = $learningPath->lessons()
            ->published()
            ->where('slug', $lessonSlug)
            ->with('tags')
            ->firstOrFail();

        $pathLessons = $learningPath->lessons()
            ->published()
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'module_id', 'title', 'slug', 'order', 'published_at']);

        $currentIndex = $pathLessons->search(fn (Lesson $item): bool => $item->id === $lesson->id);
        $currentLessonIndex = $currentIndex !== false ? $currentIndex + 1 : 1;
        $totalPublishedLessons = $pathLessons->count();

        $previousLesson = $currentIndex !== false && $currentIndex > 0
            ? $pathLessons->get($currentIndex - 1)
            : null;

        $nextLesson = $currentIndex !== false && $currentIndex < $totalPublishedLessons - 1
            ? $pathLessons->get($currentIndex + 1)
            : null;

        $document = Markdown::renderWithToc($lesson->content);
        $readingMinutes = Markdown::readingMinutes($lesson->content);

        $sidebarGroups = $this->moduleGroupsForLessons($learningPath, $pathLessons);
        $ungroupedLessons = $this->ungroupedLessons($pathLessons, $sidebarGroups);

        $lessonPositions = $pathLessons
            ->values()
            ->mapWithKeys(fn (Lesson $lesson, int $index): array => [$lesson->id => $index + 1]);

        return view('learn.lesson', compact(
            'learningPath',
            'lesson',
            'pathLessons',
            'previousLesson',
            'nextLesson',
            'currentLessonIndex',
            'totalPublishedLessons',
            'document',
            'readingMinutes',
            'sidebarGroups',
            'ungroupedLessons',
            'lessonPositions',
        ));
    }

    /**
     * Build the published module groups for the learning path detail page.
     *
     * @return Collection<int, array{module: Module, lessons: Collection<int, Lesson>, readingMinutes: int}>
     */
    protected function publishedModuleGroups(LearningPath $learningPath): Collection
    {
        return $learningPath->modules()
            ->published()
            ->with([
                'lessons' => function ($query) {
                    $query->published()
                        ->orderBy('order', 'asc')
                        ->orderBy('id', 'asc');
                },
            ])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->filter(fn (Module $module): bool => $module->lessons->isNotEmpty())
            ->values()
            ->map(fn (Module $module): array => [
                'module' => $module,
                'lessons' => $module->lessons,
                'readingMinutes' => $module->lessons->sum(
                    fn (Lesson $lesson): int => Markdown::readingMinutes($lesson->content)
                ),
            ]);
    }

    /**
     * Build module groups for a lesson sidebar from an already loaded lesson list.
     *
     * @param  Collection<int, Lesson>  $lessons
     * @return Collection<int, array{module: Module, lessons: Collection<int, Lesson>}>
     */
    protected function moduleGroupsForLessons(LearningPath $learningPath, Collection $lessons): Collection
    {
        if ($lessons->every(fn (Lesson $lesson): bool => $lesson->module_id === null)) {
            return collect();
        }

        $publishedModules = $learningPath->modules()
            ->published()
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return $publishedModules
            ->map(function (Module $module) use ($lessons): array {
                return [
                    'module' => $module,
                    'lessons' => $lessons
                        ->filter(fn (Lesson $lesson): bool => $lesson->module_id === $module->id)
                        ->values(),
                ];
            })
            ->filter(fn (array $group): bool => $group['lessons']->isNotEmpty())
            ->values();
    }

    /**
     * Determine which lessons are not shown inside a published module group.
     *
     * @param  Collection<int, Lesson>  $lessons
     * @param  Collection<int, array{module: Module, lessons: Collection<int, Lesson>}>  $groups
     * @return Collection<int, Lesson>
     */
    protected function ungroupedLessons(Collection $lessons, Collection $groups): Collection
    {
        $groupedLessonIds = $groups
            ->flatMap(fn (array $group) => $group['lessons']->pluck('id'))
            ->all();

        return $lessons
            ->reject(fn (Lesson $lesson): bool => in_array($lesson->id, $groupedLessonIds, true))
            ->values();
    }
}
