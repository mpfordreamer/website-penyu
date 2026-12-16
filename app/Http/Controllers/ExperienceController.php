<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'category' => ['nullable', 'string', 'max:80']]);
        $query = Experience::published()->latest('published_at');
        $category = $filters['category'] ?? '';
        if ($category !== null && $category !== '') {
            $query->where('category', $category);
        }
        $search = $filters['q'] ?? '';
        if ($search !== null && $search !== '') {
            $locale = app()->getLocale();
            $query->where(fn ($builder) => $builder->whereLike('title->'.$locale, '%'.$search.'%')->orWhereLike('summary->'.$locale, '%'.$search.'%'));
        }

        return view('experiences.index', [
            'experiences' => $query->paginate(9)->withQueryString(),
            'categories' => Experience::published()->distinct()->orderBy('category')->pluck('category')->all(),
            'filters' => array_merge(['q' => '', 'category' => ''], $filters),
        ]);
    }

    public function show(string $locale, string $experience)
    {
        return view('experiences.show', ['experience' => Experience::published()->where('slug', $experience)->firstOrFail()]);
    }
}
