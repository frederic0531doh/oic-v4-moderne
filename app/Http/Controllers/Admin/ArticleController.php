<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Espace de gestion des actualités (liste, accueil, page article).
 * Les images envoyées sont stockées sur le disque public (storage/app/public/articles).
 */
class ArticleController extends Controller
{
    /**
     * Préfixe des images envoyées depuis l'administration (servies par le lien public/storage).
     */
    private const UPLOAD_PREFIX = 'storage/';

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        return view('admin.articles.index', [
            'search' => $search,
            'articles' => Article::query()
                ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('title', 'like', '%'.$search.'%')->orWhere('excerpt', 'like', '%'.$search.'%')))
                ->ordered()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article([
                'category' => Article::CATEGORIES[0],
                'date_label' => now()->translatedFormat('j F Y'),
                'is_published' => true,
                'sort_order' => 0,
            ]),
            'otherArticles' => Article::query()->ordered()->pluck('title', 'slug'),
        ]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = DB::transaction(function () use ($request): Article {
            $article = new Article($this->attributes($request));
            $article->slug = $request->validated('slug') ?: Article::uniqueSlug($article->title);
            $article->published_at = now();
            $article->image = $this->storeImage($request) ?? null;
            $this->releaseExclusiveFlags($article);
            $article->save();

            return $article;
        });

        return to_route('admin.articles.edit', $article)->with('status', 'L’actualité a été créée.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'otherArticles' => Article::query()->whereKeyNot($article->getKey())->ordered()->pluck('title', 'slug'),
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        DB::transaction(function () use ($request, $article): void {
            $article->fill($this->attributes($request));
            $article->slug = $request->validated('slug') ?: $article->slug;

            $newImage = $this->storeImage($request);

            if ($newImage !== null || $request->boolean('remove_image')) {
                $this->deleteUploadedImage($article->image);
                $article->image = $newImage;
            }

            $this->releaseExclusiveFlags($article);
            $article->save();
        });

        return to_route('admin.articles.edit', $article)->with('status', 'L’actualité a été mise à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteUploadedImage($article->image);
        $article->delete();

        return to_route('admin.articles.index')->with('status', 'L’actualité « '.$article->title.' » a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(ArticleRequest $request): array
    {
        return [
            ...Arr::except($request->validated(), ['slug', 'image', 'remove_image']),
            'related' => $request->validated('related') ?: null,
            'sort_order' => (int) $request->validated('sort_order'),
            'translations' => Article::cleanTranslations($request->validated('translations')),
        ];
    }

    /**
     * Une seule actualité « À la une », et une seule par position sur l'accueil.
     */
    private function releaseExclusiveFlags(Article $article): void
    {
        if ($article->is_featured) {
            Article::query()->whereKeyNot($article->getKey() ?? 0)->update(['is_featured' => false]);
        }

        if ($article->home_position !== null) {
            Article::query()->whereKeyNot($article->getKey() ?? 0)->where('home_position', $article->home_position)->update(['home_position' => null]);
        }
    }

    private function storeImage(ArticleRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return self::UPLOAD_PREFIX.$request->file('image')->store('articles', 'public');
    }

    /**
     * Supprime une image envoyée depuis l'administration (les photos fournies avec le site restent intactes).
     */
    private function deleteUploadedImage(?string $image): void
    {
        if ($image !== null && str_starts_with($image, self::UPLOAD_PREFIX.'articles/')) {
            Storage::disk('public')->delete(substr($image, strlen(self::UPLOAD_PREFIX)));
        }
    }
}
