<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\Lesson;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicSearchController extends Controller
{
    /**
     * Display search results for public posts, projects, learning paths, and lessons.
     */
    public function index(Request $request): View
    {
        $query = trim((string) $request->input('q'));

        if ($query === '') {
            return view('search.index', [
                'query' => '',
                'posts' => null,
                'projects' => null,
                'learningPaths' => null,
                'lessons' => null,
            ]);
        }

        $posts = Post::query()
            ->published()
            ->with(['category', 'tags'])
            ->where(function (Builder $builder) use ($query) {
                $builder->where('title', 'like', "%{$query}%")
                    ->orWhere('excerpt', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%")
                    ->orWhereHas('category', function (Builder $categoryQuery) use ($query) {
                        $categoryQuery->where('name', 'like', "%{$query}%");
                    })
                    ->orWhereHas('tags', function (Builder $tagQuery) use ($query) {
                        $tagQuery->where('name', 'like', "%{$query}%");
                    });
            })
            ->latest('published_at')
            ->paginate(10, ['*'], 'posts_page')
            ->withQueryString();

        $projects = Project::query()
            ->published()
            ->with(['category', 'technologies'])
            ->where(function (Builder $builder) use ($query) {
                $builder->where('title', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate(10, ['*'], 'projects_page')
            ->withQueryString();

        $learningPaths = LearningPath::query()
            ->published()
            ->withCount([
                'lessons' => fn (Builder $lessonQuery) => $lessonQuery->published(),
            ])
            ->where(function (Builder $builder) use ($query) {
                $builder->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate(10, ['*'], 'paths_page')
            ->withQueryString();

        $lessons = Lesson::query()
            ->published()
            ->whereHas('learningPath', fn (Builder $pathQuery) => $pathQuery->published())
            ->with('learningPath')
            ->where(function (Builder $builder) use ($query) {
                $builder->where('title', 'like', "%{$query}%")
                    ->orWhere('excerpt', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%")
                    ->orWhereHas('tags', function (Builder $tagQuery) use ($query) {
                        $tagQuery->where('name', 'like', "%{$query}%");
                    });
            })
            ->latest('published_at')
            ->paginate(10, ['*'], 'lessons_page')
            ->withQueryString();

        return view('search.index', compact('posts', 'projects', 'learningPaths', 'lessons', 'query'));
    }
}
