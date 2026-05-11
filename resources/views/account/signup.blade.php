<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property & Auto Marketplace · Houses & Cars</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* floating icons animation (replacing code snippets) */
        .floating-icon {
            position: absolute;
            color: rgba(255,255,255,0.2);
            font-size: 2.5rem;
            animation: floatSoft 8s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes floatSoft {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        /* subtle glow for heading */
        .neon-glow {
            text-shadow: 0 0 8px rgba(59, 130, 246, 0.6);
        }
        /* house/car blend background hint */
        .bg-pattern {
            background: radial-gradient(circle at 10% 30%, rgba(6, 181, 212, 0.563) 0%, transparent 30%),
                        radial-gradient(circle at 90% 70%, rgba(37, 99, 235, 0.1) 0%, transparent 30%);
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <!-- Main section: deep blue background with subtle pattern -->
    <section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-blue-900 to-indigo-600 relative text-white px-6 bg-pattern">

        <!-- Floating house & car icons (ambient) -->
        <div class="floating-icon" style="top: 12%; left: 8%;"><i class="fa-solid fa-house"></i></div>
        <div class="floating-icon" style="top: 18%; right: 12%; animation-delay: 1s; font-size: 3rem;"><i class="fa-solid fa-car"></i></div>
        <div class="floating-icon" style="bottom: 15%; left: 15%; animation-delay: 2.5s;"><i class="fa-solid fa-key"></i></div>
        <div class="floating-icon" style="bottom: 25%; right: 18%; animation-delay: 0.8s;"><i class="fa-solid fa-truck"></i></div>
        <div class="floating-icon" style="top: 40%; left: 25%; animation-delay: 3s; font-size: 2rem;"><i class="fa-solid fa-building"></i></div>
        <div class="floating-icon" style="top: 65%; right: 28%; animation-delay: 1.8s;"><i class="fa-solid fa-garage"></i></div>
        <div class="floating-icon" style="bottom: 40%; left: 40%; animation-delay: 0.3s;"><i class="fa-solid fa-gas-pump"></i></div>

        <!-- Sign Up Card – redesigned for houses & cars -->
        <div class="bg-gray-600/50 backdrop-blur-md shadow-2xl p-10 rounded-xl w-full max-w-md z-10 m-6 border border-blue-500/30">
            <div class="text-center mb-8">
                <!-- House & Car icon cluster (replaced profile image) -->
                <div class="flex justify-center items-center gap-4 bg-gradient-to-br from-blue-500/20 to-cyan-500/20  w-36 h-36 mx-auto shadow-xl border border-blue-400/30 backdrop-blur-sm">
                    <i class="fa-solid fa-house text-5xl text-blue-300 drop-shadow-lg"></i>
                    <i class="fa-solid fa-car text-5xl text-cyan-300 drop-shadow-lg"></i>
                </div>
                <!-- Welcome text specific to property & auto -->
                <h2 class="text-4xl font-bold neon-glow mt-2">Join as Buyer</h2>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-400 to-cyan-400 mx-auto mt-3 rounded-full"></div>
            </div>

            <!-- Sign-up form (fields unchanged but context adapted) -->
            <form action="/signup" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-blue-300 mb-1"><i class="fa-regular fa-user mr-1"></i>Full Name</label>
                    <input type="text" name="name" class="w-full px-4 py-3 bg-gray-800/80 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 border border-gray-700" placeholder="e.g. Alex Rivera" required />
                </div>
                @error('name')
                    <span class="text-sm text-red-300">{{$message}}</span>
                @enderror

                <div>
                    <label class="block text-sm font-semibold text-blue-300 mb-1"><i class="fa-regular fa-envelope mr-1"></i>Email</label>
                    <input type="email" name="email" class="w-full px-4 py-3 bg-gray-800/80 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 border border-gray-700" placeholder="you@example.com" required />
                </div>
                @error('email')
                    <span class="text-sm text-red-300">{{$message}}</span>
                @enderror

                <div>
                    <label class="block text-sm font-semibold text-blue-300 mb-1"><i class="fa-solid fa-lock mr-1"></i>Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 bg-gray-800/80 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 border border-gray-700" placeholder="••••••••" required />
                </div>
                @error('password')
                    <span class="text-sm text-red-300">{{$message}}</span>
                @enderror

                <div>
                    <label class="block text-sm font-semibold text-blue-300 mb-1"><i class="fa-solid fa-lock mr-1"></i>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-gray-800/80 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 border border-gray-700" placeholder="••••••••" required />
                </div>

                <!-- Extra option: interest (subtle addition for property/cars) -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center space-x-2 text-gray-300">
                        <input type="checkbox" class="accent-cyan-400 rounded" name="interest_both" />
                        <span>I'm interested in both houses & cars</span>
                    </label>
                    <a href="#" class="text-cyan-400 hover:underline text-sm">Why both?</a>
                </div>

                <!-- CTA button with house/car hint -->
                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full font-semibold hover:scale-[1.02] transition-all duration-300 shadow-lg hover:shadow-blue-500/30 flex items-center justify-center gap-2 text-lg">
                    <i class="fa-solid fa-house-circle-check"></i> Sign up & start exploring <i class="fa-solid fa-car-side"></i>
                </button>
            </form>

            <!-- Footer link with house/car icons -->
            <p class="text-sm text-center text-gray-400 mt-6 border-t border-gray-800 pt-5">
                <i class="fa-regular fa-circle-check text-blue-400 mr-1"></i> Already have an account?
                <a href="/Login" class="text-cyan-400 hover:underline font-medium">Log in</a>
                <span class="mx-2">•</span>
                <i class="fa-solid fa-phone-volume text-blue-400"></i>
                <a href="#" class="text-cyan-400 hover:underline text-sm ml-1">Contact agent</a>
            </p>

            <!-- tiny tagline -->
            <p class="text-xs text-center text-blue-300/70 mt-3">Houses · Apartments · Cars · SUVs · Trucks</p>
        </div>

        <!-- extra floating element (for style) -->
        <div class="absolute bottom-5 left-5 text-blue-300/20 text-7xl rotate-12 hidden lg:block"><i class="fa-solid fa-keys"></i></div>
        <div class="absolute top-20 right-5 text-cyan-300/20 text-8xl hidden lg:block"><i class="fa-solid fa-tree"></i></div>
    </section>
</body>
</html>