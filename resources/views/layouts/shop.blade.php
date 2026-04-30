<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Melodic Harmony</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#FAFAFA] min-h-screen flex flex-col font-['Plus_Jakarta_Sans']">

    <nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 h-20 flex items-center">
        <div class="max-w-7xl mx-auto px-6 w-full flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-black text-indigo-600 uppercase tracking-tighter">Melodic.</a>
            <div class="hidden md:flex space-x-8">
                <a href="{{ url('/') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600">Home</a>
                <a href="{{ route('product.create') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600">Add Product</a>
                <a href="{{ route('contact') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600">Contact</a>
            </div>
            <button class="bg-black text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase">Sign In</button>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t py-10 text-center text-[10px] font-black text-gray-300 uppercase tracking-widest">
        &copy; 2026 Melodic Harmony Store
    </footer>
</body>
</html>