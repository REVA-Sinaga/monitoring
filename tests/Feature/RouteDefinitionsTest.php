<?php

namespace Tests\Feature;

use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteDefinitionsTest extends TestCase
{
    public function test_required_application_routes_are_registered(): void
    {
        $requiredRouteNames = [
            'login',
            'login.process',
            'logout',
            'admin.dashboard',
            'admin.kegiatan.index',
            'admin.kegiatan.create',
            'admin.kegiatan.store',
            'admin.kegiatan.detail',
            'admin.kegiatan.selesaikan',
            'admin.tugas.bagikan',
            'admin.tugas.simpan',
            'admin.users.index',
            'admin.laporan.bulanan',
            'admin.laporan.tahunan',
            'admin.laporan.per-petugas',
            'admin.galeri.index',
            'admin.penilaian.index',
            'admin.kejadian-darurat.index',
            'admin.notifikasi.index',
            'admin.profil.edit',
            'pimpinan.dashboard',
            'pimpinan.izin-kegiatan.index',
            'pimpinan.izin-kegiatan.setujui',
            'pimpinan.izin-kegiatan.tolak',
            'pimpinan.monitoring',
            'pimpinan.kegiatan.detail',
            'pimpinan.laporan.bulanan',
            'pimpinan.laporan.tahunan',
            'pimpinan.laporan.per-petugas',
            'pimpinan.galeri.index',
            'pimpinan.kejadian-darurat.index',
            'pimpinan.penilaian.index',
            'pimpinan.notifikasi.index',
            'pimpinan.profil.edit',
            'petugas.dashboard',
            'petugas.tugas.index',
            'petugas.tugas.terima',
            'petugas.tugas.tolak',
            'petugas.kegiatan.detail',
            'petugas.laporan.create',
            'petugas.laporan.store',
            'petugas.laporan.edit',
            'petugas.laporan.update',
            'petugas.laporan.riwayat',
            'petugas.laporan.riwayat.pdf',
            'petugas.penilaian.index',
            'petugas.galeri.index',
            'petugas.notifikasi.index',
            'petugas.profil.edit',
            'notifikasi.unread',
        ];

        foreach ($requiredRouteNames as $routeName) {
            $this->assertTrue(
                Route::has($routeName),
                "Route [{$routeName}] belum terdaftar.",
            );
        }
    }

    public function test_route_names_and_http_signatures_are_unique(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes());

        $routeNames = $routes
            ->map(fn (IlluminateRoute $route) => $route->getName())
            ->filter()
            ->values();

        $signatures = $routes
            ->flatMap(fn (IlluminateRoute $route) => collect($route->methods())
                ->reject(fn (string $method) => $method === 'HEAD')
                ->map(fn (string $method) => "{$method} {$route->uri()}"))
            ->values();

        $this->assertSame(
            $routeNames->count(),
            $routeNames->unique()->count(),
            'Terdapat nama route yang duplikat.',
        );

        $this->assertSame(
            $signatures->count(),
            $signatures->unique()->count(),
            'Terdapat kombinasi HTTP method dan URI yang duplikat.',
        );
    }

    public function test_role_routes_use_authentication_and_role_middleware(): void
    {
        foreach (['admin', 'pimpinan', 'petugas'] as $role) {
            $roleRoutes = collect(Route::getRoutes()->getRoutes())
                ->filter(fn (IlluminateRoute $route) => str_starts_with($route->uri(), "{$role}/"));

            $this->assertNotEmpty($roleRoutes, "Route untuk role {$role} belum tersedia.");

            foreach ($roleRoutes as $route) {
                $middleware = $route->gatherMiddleware();

                $this->assertContains('auth', $middleware);
                $this->assertContains("role:{$role}", $middleware);
            }
        }
    }
}
