<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(['category', 'subcategory'])],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('parent_id'),
            ],
            'trashed' => ['nullable', 'boolean'],
        ]);
        $trashed = (bool) ($filters['trashed'] ?? false);
        $search = $filters['search'] ?? '';
        $type = $filters['type'] ?? '';
        $parentId = $filters['parent_id'] ?? '';

        $categories = ($trashed ? Category::onlyTrashed() : Category::query())
            ->with('parent')
            ->when($type === 'category', fn ($query) => $query->whereNull('parent_id'))
            ->when($type === 'subcategory', fn ($query) => $query->whereNotNull('parent_id'))
            ->when($parentId !== '', fn ($query) => $query->where('parent_id', $parentId))
            ->when($search, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('parent', function ($query) use ($search): void {
                            $query->withTrashed()->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'search' => $search,
            'type' => $type,
            'parentId' => $parentId,
            'parentCategories' => Category::withTrashed()
                ->whereNull('parent_id')
                ->orderBy('name')
                ->get(),
            'trashed' => $trashed,
            'categoryCount' => Category::query()->whereNull('parent_id')->count(),
            'subcategoryCount' => Category::query()->whereNotNull('parent_id')->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $selectedParentId = $request->query('parent_id');
        $createType = $request->query('type') === 'subcategory' ? 'subcategory' : 'category';
        $parentCategories = Category::query()->whereNull('parent_id')->orderBy('name')->get();

        return view('admin.categories.form', [
            'category' => new Category,
            'parentCategories' => $parentCategories,
            'selectedParentId' => $selectedParentId,
            'createType' => $createType,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'type' => ['required', Rule::in(['category', 'subcategory'])],
        ]);

        if ($request->input('type') === 'category') {
            $request->merge(['parent_id' => null]);
            if (!$request->has('commission_percentage')) {
                $request->merge(['commission_percentage' => 0]);
            }
        }

        $data = $request->validate($this->rules($request));
        if ($request->input('type') === 'subcategory' && empty($data['parent_id'])) {
            return back()->withInput()->withErrors([
                'parent_id' => 'Choose a parent category for this subcategory.',
            ]);
        }

        $imagePath = $this->storeImage($request);
        unset($data['image'], $data['remove_image']);
        if ($imagePath !== null) {
            $data['image_path'] = $imagePath;
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('status', 'Category saved.');
    }

    public function edit(Category $category): View
    {
        $parentCategories = Category::query()
            ->whereNull('parent_id')
            ->whereKeyNot($category->getKey())
            ->orderBy('name')
            ->get();

        return view('admin.categories.form', [
            'category' => $category,
            'parentCategories' => $parentCategories,
            'selectedParentId' => $category->parent_id,
            'createType' => null,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        if ($category->children()->withTrashed()->exists() && $request->filled('parent_id')) {
            return back()->withInput()->withErrors([
                'parent_id' => 'A category with subcategories must remain a top-level category.',
            ]);
        }

        $data = $request->validate($this->rules($request, $category));
        $newImagePath = $this->storeImage($request);
        $oldImagePath = $category->image_path;

        unset($data['image'], $data['remove_image']);
        if ($newImagePath !== null) {
            $data['image_path'] = $newImagePath;
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $category->update($data);
        if ($oldImagePath && $oldImagePath !== $category->image_path) {
            $this->deleteImage($oldImagePath);
        }

        return redirect()->route('admin.categories.index')
            ->with('status', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        DB::transaction(function () use ($category): void {
            $category->children()->get()->each->delete();
            $category->delete();
        });

        return redirect()->route('admin.categories.index')
            ->with('status', 'Category moved to recently deleted.');
    }

    public function restore(int $category): RedirectResponse
    {
        $category = Category::onlyTrashed()->findOrFail($category);

        if ($category->parent_id && $category->parent()->first()?->trashed()) {
            return back()->withErrors([
                'category' => 'Restore the parent category before restoring this subcategory.',
            ]);
        }

        $category->restore();

        return redirect()->route('admin.categories.index', ['trashed' => 1])
            ->with('status', 'Category restored.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(Request $request, ?Category $category = null): array
    {
        $parentId = $request->input('parent_id');
        $nameRule = Rule::unique('categories', 'name')
            ->where(function (Builder $query) use ($parentId): Builder {
                return $parentId === null
                    ? $query->whereNull('parent_id')->whereNull('deleted_at')
                    : $query->where('parent_id', $parentId)->whereNull('deleted_at');
            });

        if ($category) {
            $nameRule->ignore($category->getKey());
        }

        return [
            'name' => ['required', 'string', 'max:120', $nameRule],
            'description' => ['nullable', 'string', 'max:2000'],
            'commission_percentage' => $parentId === null
                ? ['sometimes', 'required', 'numeric', 'between:0,100']
                : ['nullable', 'numeric', 'between:0,100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->whereNull('deleted_at')
                    ->whereNull('parent_id'),
            ],
        ];
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('categories', 'public');
        if (!is_string($path)) {
            throw new RuntimeException('Unable to store the category image.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (!Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Unable to remove the previous category image.');
        }
    }
}
