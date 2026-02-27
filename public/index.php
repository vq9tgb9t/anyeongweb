<?php

declare(strict_types=1);

session_start();

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/') {
    header('Location: /login');
    exit;
}

$protectedPaths = ['/dashboard', '/produk', '/pesanan', '/pelanggan', '/laporan', '/pengaturan'];

if (in_array($path, $protectedPaths, true) && !isset($_SESSION['user'])) {
    header('Location: /login');
    exit;
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/../app/views/' . $view . '.php';
}

if ($path === '/login' && $method === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user'] = [
            'username' => $username,
            'name' => 'Admin',
        ];

        header('Location: /dashboard');
        exit;
    }

    render('auth/login', [
        'pageTitle' => 'Login Admin',
        'currentPath' => '/login',
        'showNavbar' => false,
        'errorMessage' => 'Nama pengguna atau kata sandi salah.',
    ]);
    exit;
}

if ($path === '/logout') {
    session_unset();
    session_destroy();

    render('auth/logout', [
        'pageTitle' => 'Logout',
        'currentPath' => '/logout',
        'showNavbar' => true,
    ]);
    exit;
}

$routes = [
    '/login' => ['view' => 'auth/login', 'title' => 'Login Admin', 'navbar' => false],
    '/dashboard' => ['view' => 'dashboard/index', 'title' => 'Dashboard', 'navbar' => true],
    '/produk' => ['view' => 'produk/index', 'title' => 'Produk', 'navbar' => true],
    '/pesanan' => ['view' => 'pesanan/index', 'title' => 'Pesanan', 'navbar' => true],
    '/pelanggan' => ['view' => 'pelanggan/index', 'title' => 'Pelanggan', 'navbar' => true],
    '/laporan' => ['view' => 'laporan/index', 'title' => 'Laporan', 'navbar' => true],
    '/pengaturan' => ['view' => 'pengaturan/index', 'title' => 'Pengaturan', 'navbar' => true],
];

if (!isset($routes[$path])) {
    http_response_code(404);
    render('pages/placeholder', [
        'pageTitle' => '404 - Halaman Tidak Ditemukan',
        'currentPath' => $path,
        'showNavbar' => false,
        'heading' => '404',
        'description' => 'Halaman yang kamu cari tidak tersedia.',
    ]);
    exit;
}

$route = $routes[$path];
render($route['view'], [
    'pageTitle' => $route['title'],
    'currentPath' => $path,
    'showNavbar' => $route['navbar'],
]);
