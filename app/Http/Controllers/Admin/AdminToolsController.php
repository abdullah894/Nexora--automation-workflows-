<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\N8nApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminToolsController extends Controller
{
    public function index(): View
    {
        $tools = N8nApp::query()
            ->orderBy('name')
            ->get()
            ->map(fn (N8nApp $app) => $this->toolPayload($app));

        $categories = $tools->pluck('category')->unique()->filter()->values();

        return view('admin.tools.index', compact('tools', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        N8nApp::create([
            'name' => $data['name'],
            'category' => $data['category'],
            'icon' => $data['icon'],
            'color' => 'violet',
            'description' => $data['description'] ?? '',
            'status' => $data['status'],
            'url' => '',
            'token' => '',
        ]);

        return redirect()->route('admin.tools.index')
            ->with('success', "Tool \"{$data['name']}\" added successfully.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $this->validated($request);

        $app = N8nApp::query()->findOrFail($id);
        $app->update([
            'name' => $data['name'],
            'category' => $data['category'],
            'icon' => $data['icon'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        N8nApp::query()->findOrFail($id)->delete();

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool removed successfully.');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function getCatalog(): Collection
    {
        return N8nApp::query()
            ->orderBy('name')
            ->get()
            ->map(fn (N8nApp $app) => $this->toolPayload($app));
    }

    /**
     * @return array<string, mixed>
     */
    private function toolPayload(N8nApp $app): array
    {
        return [
            'id' => $app->id,
            'name' => $app->name,
            'category' => $app->category,
            'icon' => $app->icon,
            'description' => $app->description ?? '',
            'status' => $app->status,
            'color' => $app->color ?? 'violet',
        ];
    }

    /**
     * @return array{name: string, category: string, icon: string|null, description: ?string, status: string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:60'],
            'icon' => ['nullable', 'string'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
