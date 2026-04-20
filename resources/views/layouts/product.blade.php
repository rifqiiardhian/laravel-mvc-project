<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Page')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body>
        <nav class="bg-white shadow-sm p-4">
            <div class="container mx-auto flex justify-between items-center">
                <div class="space-x-4">
                    <a href="{{ route('products.index') }}" class="hover:text-blue-600">Catalog</a>
                    <a href="{{ route('products.create') }}" class="hover:text-blue-600">Add Product</a>
                </div>
            </div>
        </nav>

        <main class="container mx-auto py-8">
            @yield('content')
        </main>
    </body>
</html>