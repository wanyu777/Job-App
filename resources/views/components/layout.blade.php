<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Positions</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white pb-10">
    <div class="">
        <nav class="flex justify-between center px-10 py-6 border-b border-white/10">
            <div>
                <a href="" class="font-bold">                    
                     Logo
                </a>
            </div>
            <div class="space-x-6 font-bold">
                <a href="#">Jobs</a>
                <a href="#">Careers</a>
                <a href="#">Salaries</a>
                <a href="#">Companies</a>
            </div>
            @auth
            <div class="space-x-5 inline">
                <x-register href="/job/create">Post a job</x-register>
                <form action="/logout" method="post" class="inline">
                    @csrf
                    @method('delete')
                    <button class="hover:cursor-pointer rounded-md border border-white/10 px-4 py-1 text-2xl font-semibold">Log Out</button>
                </form>
            </div>
            
            @endauth

            @guest
            <div class="space-x-6 font-bold">
                    <x-register href="/register">Register</x-register>
                <a href="/login" class="rounded-md border border-white/10 px-4 py-1 text-2xl font-semibold">Log In</a>
            </div>
            @endguest
        </nav>
        <main class="mt-10 max-w-[1186px] mx-auto">
            {{ $slot }}
        </main>
    </div>
</body>
</html>