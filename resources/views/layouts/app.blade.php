 <!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
 
     <title>Rental Kostum App</title>
 
     <!-- Fonts -->
     <link rel="preconnect" href="https://fonts.bunny.net">
     <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
 
     <!-- Styles -->
     <script src="https://cdn.tailwindcss.com"></script>
 
 </head>
 <body class="antialiased bg-gray-100">
     <nav class="bg-white shadow-md">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
             <div class="flex justify-between h-16">
                 <div class="flex">
                     <a href="{{ route('costumes.index') }}" class="shrink-0 flex items-center font-bold text-xl">
                         RentalApp
                     </a>
                 </div>
             </div>
         </div>
     </nav>
     <main class="py-10">
         @yield('content')
     </main>
 </body>
 </html>