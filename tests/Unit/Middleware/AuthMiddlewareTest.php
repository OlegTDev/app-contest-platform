<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ModeratorMiddleware;
use App\Models\User;
use Illuminate\Http\Request;

describe('AdminMiddleware', function () {
    it('allows admin users through', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $request = Request::create('/admin', 'GET');
        $request->setUser($admin);

        $response = (new AdminMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(200);
    });

    it('rejects moderator users', function () {
        $moderator = User::factory()->create(['role' => 'moderator']);
        $request = Request::create('/admin', 'GET');
        $request->setUser($moderator);

        $response = (new AdminMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(403);
    });

    it('rejects regular users', function () {
        $user = User::factory()->create(['role' => 'user']);
        $request = Request::create('/admin', 'GET');
        $request->setUser($user);

        $response = (new AdminMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(403);
    });

    it('rejects unauthenticated users', function () {
        $request = Request::create('/admin', 'GET');

        $response = (new AdminMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(302);
    });
});

describe('ModeratorMiddleware', function () {
    it('allows admin users through', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $request = Request::create('/admin/contests', 'GET');
        $request->setUser($admin);

        $response = (new ModeratorMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(200);
    });

    it('allows moderator users through', function () {
        $moderator = User::factory()->create(['role' => 'moderator']);
        $request = Request::create('/admin/contests', 'GET');
        $request->setUser($moderator);

        $response = (new ModeratorMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(200);
    });

    it('rejects regular users', function () {
        $user = User::factory()->create(['role' => 'user']);
        $request = Request::create('/admin/contests', 'GET');
        $request->setUser($user);

        $response = (new ModeratorMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(403);
    });

    it('rejects unauthenticated users', function () {
        $request = Request::create('/admin/contests', 'GET');

        $response = (new ModeratorMiddleware)->handle($request, fn ($r) => response('ok'));

        expect($response->getStatusCode())->toBe(302);
    });
});
