<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile; 
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class PageController extends Controller
{

    public function userpxrofile() {
        $user = User::find(1);
        echo $user->profile->bio;
    }

    public function maintenance(Request $request)
    {
        return response()->view('maintenance', [
            'routes' => $this->availableMaintenanceRoutes(),
            'selectedRoutes' => $this->storedMaintenanceRoutes(),
            'managerMode' => $request->boolean('manage'),
        ], 503);
    }

    public function demo()
    {
        return view('demo');
    }

    public function updateMaintenanceRoutes(Request $request)
    {
        $validated = $request->validate([
            'routes' => ['array'],
            'routes.*' => ['string'],
            'maintenance_url' => ['nullable', 'string', 'max:255'],
        ]);

        $availableMaintenanceRoutes = collect($this->availableMaintenanceRoutes());

        $availableRoutes = $availableMaintenanceRoutes
            ->pluck('name')
            ->filter()
            ->values()
            ->all();

        $routeNameByUri = $availableMaintenanceRoutes
            ->mapWithKeys(function (array $route) {
                $uri = trim((string) $route['uri'], '/');
                return [($uri === '' ? '/' : $uri) => $route['name']];
            })
            ->all();

        $selectedRoutes = array_values(array_intersect($validated['routes'] ?? [], $availableRoutes));

        $manualInput = trim((string) ($validated['maintenance_url'] ?? ''));

        if ($manualInput !== '') {
            $manualRoute = $this->resolveRouteNameFromInput($manualInput, $availableRoutes, $routeNameByUri);

            if ($manualRoute === null) {
                return back()
                    ->withInput()
                    ->withErrors(['maintenance_url' => 'URL or route name was not found in named routes.']);
            }

            if (! in_array($manualRoute, $selectedRoutes, true)) {
                $selectedRoutes[] = $manualRoute;
            }
        }

        $this->storeMaintenanceRoutes($selectedRoutes);

        return back()->with('status', 'Selected routes were updated.');
    }

    private function resolveRouteNameFromInput(string $input, array $availableRouteNames, array $routeNameByUri): ?string
    {
        if (in_array($input, $availableRouteNames, true)) {
            return $input;
        }

        $parsedPath = parse_url($input, PHP_URL_PATH);
        $path = is_string($parsedPath) && $parsedPath !== '' ? $parsedPath : $input;
        $normalizedPath = trim($path, '/');
        $normalizedPath = $normalizedPath === '' ? '/' : $normalizedPath;

        return $routeNameByUri[$normalizedPath] ?? null;
    }

    private function availableMaintenanceRoutes(): array
    {
        return collect(Route::getRoutes())
            ->map(function ($route) {
                return [
                    'name' => $route->getName(),
                    'uri' => $route->uri(),
                    'methods' => collect($route->methods())
                        ->reject(fn ($method) => in_array($method, ['HEAD', 'OPTIONS'], true))
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn (array $route) => filled($route['name']) && ! str_starts_with($route['name'], 'maintenance'))
            ->sortBy('name')
            ->values()
            ->all();
    }

    private function storedMaintenanceRoutes(): array
    {
        $path = $this->maintenanceRoutesPath();

        if (! File::exists($path)) {
            return [];
        }

        $routes = json_decode(File::get($path), true);

        return is_array($routes) ? array_values($routes) : [];
    }

    private function storeMaintenanceRoutes(array $routes): void
    {
        $path = $this->maintenanceRoutesPath();
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode(array_values($routes), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function maintenanceRoutesPath(): string
    {
        return storage_path('app/maintenance/routes.json');
    }
}
