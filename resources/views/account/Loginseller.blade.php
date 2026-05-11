<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Seller · Log In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* kept minimal – only for the floating effect (unused) */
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
                src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" 
                alt="Modern house exterior - real estate login" 
                class="absolute inset-0 w-full h-full object-cover"
            >
            <!-- subtle overlay to ensure card readability if needed -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/5 to-transparent"></div>
        </div>

        <!-- RIGHT COLUMN: login card (exactly the same structure, only visual styles updated) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-8">
            <!-- Login Card – light, airy, with subtle shadow -->
            <div class="bg-white/80 backdrop-blur-sm border border-gray-200 shadow-xl p-10 rounded-xl w-full max-w-md z-10">
                <div class="text-center mb-10">
                    <!-- house icon instead of profile image (seller theme) -->
                    <div class="mb-4 flex justify-center">
                        <div class="w-[150px] h-[150px] rounded-full bg-blue-50 flex items-center justify-center shadow-md border-2 border-blue-200">
                            <i class="fas fa-key text-6xl text-blue-600"></i> <!-- key icon for login -->
                        </div>
                    </div>
                    <h2 class="text-4xl font-bold text-gray-800 soft-glow mb-2">Seller Log In</h2>
                    <p class="text-blue-600 font-medium text-sm">Access your property dashboard 🔑</p>
                    <div class="mt-4"></div>
                </div>

                <form action="/Loginseller" method="POST" class="space-y-6">
                    @csrf
                    <!-- Name field is commented out in original, we keep it commented -->
                    {{-- <div>
                        <label class="block text-sm font-semibold text-blue-700 mb-1 code-font">Name</label>
                        <input type="text" name="name" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" placeholder="Hana balkey" required />
                    </div>
                    @error('name')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror --}}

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
                    
                    <!-- hidden role field (preserved) -->
                    <input type="text" name="role" value="user" hidden />

                    <div class="flex flex-wrap justify-between items-center text-sm text-gray-600 gap-2">
                        <label class="flex items-center space-x-2">
                            
                            
                        </label>
                        <div class="space-x-3">
                            <a href="/ChangePassword" class="text-blue-600 hover:underline">Change password?</a>
                            
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-full font-semibold hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-blue-300/50">
                        Log In
                    </button>
                </form>

                <p class="text-sm text-center text-gray-500 mt-6">
                    Don't have an account?
                    <a href="/signupseller" class="text-blue-600 font-medium hover:underline">Sign up</a>
                </p>
            </div>
        </div>
    </section>
</body>
</html>