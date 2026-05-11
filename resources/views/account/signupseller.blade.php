<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Seller · Sign up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* kept minimal — only for the floating effect (unused) */
        .floating-code {
            position: absolute;
            font-family: monospace;
            color: #1e3a8a;
            opacity: 0.2;
            animation: floatUpDown 6s ease-in-out infinite;
        }
        @keyframes floatUpDown {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        /* soft shadow for heading (light theme) */
        .soft-glow {
            text-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);
        }
    </style>
</head>
<body class="bg-white">

    <!-- Main section: two columns (image left / form right) on large screens, stack on mobile -->
    <section class="min-h-screen flex flex-col lg:flex-row items-stretch bg-white">
        
        <!-- LEFT COLUMN: large image (hidden on small screens, visible on lg) -->
        <div class="hidden lg:block lg:w-1/2 relative overflow-hidden bg-blue-50">
            <img 
                src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1073&q=80" 
                alt="Modern house with pool - real estate" 
                class="absolute inset-0 w-full h-full object-cover"
            >
            <!-- optional overlay to make white card pop if needed, but image is light-friendly -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/10 to-transparent"></div>
        </div>

        <!-- RIGHT COLUMN: sign-up card (exactly the same as before, just placed here) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-8">
            <!-- Sign Up Card – light, airy, with subtle blur and shadow -->
            <div class="bg-white/80 backdrop-blur-sm border border-gray-200 shadow-xl p-10 rounded-xl w-full max-w-md z-10">
                <div class="text-center mb-10">
                    <!-- house icon instead of profile image (seller theme) -->
                    <div class="mb-4 flex justify-center">
                        <div class="w-[150px] h-[150px] rounded-full bg-blue-50 flex items-center justify-center shadow-md border-2 border-blue-200">
                            <i class="fas fa-home text-6xl text-blue-600"></i>
                        </div>
                    </div>
                    <h2 class="text-4xl font-bold text-gray-800 soft-glow mb-2">Seller Sign Up</h2>
                    <p class="text-blue-600 font-medium text-sm">List your property for rent or sale 🏡</p>
                    <div class="mt-4"></div>
                </div>

                <!-- Form: exactly same structure, @csrf preserved, all fields unchanged -->
                <form action="/signupseller" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-blue-700 mb-1 code-font">Name</label>
                        <input type="text" name="name" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" placeholder="Aesha" required />
                    </div>
                    @error('name')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

                    <div>
                        <label class="block text-sm font-semibold text-blue-700 mb-1 code-font">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" placeholder="you@example.com" required />
                    </div>
                    @error('email')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

                    <div>
                        <label class="block text-sm font-semibold text-blue-700 mb-1 code-font">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" placeholder="••••••••" required />
                    </div>
                    @error('password')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

                    <div>
                        <label class="block text-sm font-semibold text-blue-700 mb-1 code-font">Confirm Your Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" placeholder="••••••••" required />
                    </div>

                    <div class="flex justify-between items-center text-sm text-gray-600">
                        <label class="flex items-center space-x-2">
                            
                            
                        </label>
                        {{-- <a href="/forgot-password" class="text-blue-600 hover:underline">Forgot password?</a> --}}
                    </div>

                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-full font-semibold hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-blue-300/50">
                        Sign up as Seller
                    </button>
                </form>

                <p class="text-sm text-center text-gray-500 mt-6">
                    Already have an account?
                    <a href="/Loginseller" class="text-blue-600 font-medium hover:underline">Log in</a>
                </p>
            </div>
        </div>
    </section>
</body>
</html>