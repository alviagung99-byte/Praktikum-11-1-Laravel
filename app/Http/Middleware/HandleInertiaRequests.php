<?php
namespace App\Http\Middleware;
use Illuminate\Http\Request;
use Inertia\Middleware;
class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';
    public function share(Request $request): array
    {
        $user = $request->user();
        return array_merge(parent::share($request), [
            'auth' => ['user' => $user],
            'role' => $user?->role,
            'flash' => ['success' => fn () => $request->session()->get('success')],
            'sidebar' => $user ? [
                ['label' => 'Dashboard', 'href' => '/'],
                ['label' => 'Buku', 'href' => '/books'],
                ['label' => 'Peminjaman', 'href' => '/loans'],
                ...($user->role === 'admin' ? [['label' => 'Pengguna', 'href' => '/users']] : []),
            ] : [],
        ]);
    }
}
