<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Material;
use Illuminate\View\View;

class AreaController extends Controller
{
    public function home(): View
    {
        $areas = Area::query()
            ->where('is_active', true)
            ->withCount(['materials' => function ($query) {
                $query->where('is_published', true);
            }])
            ->orderBy('sort_order')
            ->get();

        $totalMaterials = $areas->sum('materials_count');

        return view('home', compact('areas', 'totalMaterials'));
    }
    /**
     * Menampilkan World Map dengan data area dari database.
     */
    public function world(): View
    {
        $layouts = [
            'math-town' => ['x' => 350, 'y' => 250, 'color' => '#e6a35c'],
            'science-lab' => ['x' => 850, 'y' => 250, 'color' => '#72c9e8'],
            'code-academy' => ['x' => 1350, 'y' => 250, 'color' => '#9b8be8'],
            'history-museum' => ['x' => 350, 'y' => 850, 'color' => '#d5a46c'],
            'language-village' => ['x' => 850, 'y' => 850, 'color' => '#e98eae'],
            'creative-studio' => ['x' => 1350, 'y' => 850, 'color' => '#70c76b'],
        ];

        $areas = Area::query()
            ->where('is_active', true)
            ->withCount(['materials' => function ($query) {
                $query->where('is_published', true);
            }])
            ->get()
            ->keyBy('slug');

        $buildings = [];

        foreach ($layouts as $slug => $layout) {
            $area = $areas->get($slug);

            if (!$area) {
                continue;
            }

            $buildings[] = [
                'slug' => $area->slug,
                'name' => $area->name,
                'emoji' => $area->icon ?: '🌍',
                'x' => $layout['x'],
                'y' => $layout['y'],
                'color' => $layout['color'],
                'description' => $area->description ?: 'Jelajahi area pembelajaran ini.',
                'materialsCount' => $area->materials_count,
                'url' => route('areas.show', $area->slug),
            ];
        }

        return view('world', compact('buildings'));
    }


    public function index(): View
    {
        $areas = Area::query()
            ->where('is_active', true)
            ->withCount(['materials' => function ($query) {
                $query->where('is_published', true);
            }])
            ->orderBy('sort_order')
            ->get();

        return view('areas.index', compact('areas'));
    }

    public function show(string $slug): View
    {
        $area = Area::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['materials' => function ($query) {
                $query->where('is_published', true)
                    ->orderBy('sort_order');
            }])
            ->firstOrFail();

        return view('areas.show', compact('area'));
    }

    public function material(string $slug): View
    {
        $material = Material::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with('area')
            ->firstOrFail();

        abort_unless($material->area && $material->area->is_active, 404);

        return view('materials.show', compact('material'));
    }
}