<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Enquiries')</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 h-14 relative flex items-center">
            <span class="font-semibold text-sm tracking-tight">BlueFuse</span>
            <div class="absolute left-1/2 -translate-x-1/2">
                <img src="/favicon.png" alt="BlueFuse" class="h-7 w-7">
            </div>
            <a href="{{ route('admin.enquiries.index') }}" class="ml-auto text-sm text-gray-400 hover:text-gray-900">
                Admin
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-10">
        @yield('content')
    </main>
</body>
</html>
