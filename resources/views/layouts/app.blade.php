 <!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
 
     <title>Rental Kostum App</title>
 
     <!-- Fonts -->
     <link rel="preconnect" href="https://fonts.bunny.net">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
 
     <!-- Styles -->
     <script src="https://cdn.tailwindcss.com"></script>
     <style>
         body {
             font-family: 'Poppins', sans-serif;
         }
     </style>
 </head>
 <body class="antialiased bg-slate-100 text-slate-800">
     <header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-lg border-b border-slate-900/10">
         <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
             <div class="flex items-center justify-between h-20">
                 <div class="flex items-center">
                     <a href="{{ route('costumes.index') }}" class="text-2xl font-bold text-sky-600 tracking-wider transition-colors hover:text-sky-700">
                         NadCosRent
                     </a>
                 </div>
                 {{-- Placeholder for future nav items like Login/Register --}}
                 <div class="flex items-center">
                     @auth
                        <span class="text-slate-600 text-sm mr-4">Halo, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="text-slate-600 hover:text-sky-600 px-3 py-2 rounded-md text-sm font-medium">
                                Logout
                            </a>
                        </form>
                     @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-sky-600 px-3 py-2 rounded-md text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="ml-2 bg-sky-600 text-white hover:bg-sky-700 px-4 py-2 rounded-md text-sm font-medium transition-colors">Register</a>
                     @endauth
                 </div>
             </div>
         </nav>
     </header>
     <main>
         @yield('content')
     </main>
 </body>
 </html>