<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change password · blue theme</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-200 min-h-screen flex items-center justify-center p-5 font-sans">

    <!-- main container: three columns (house - form - car) -->
    <div class="max-w-7xl w-full mx-auto flex flex-col lg:flex-row items-center justify-center gap-6 lg:gap-4 xl:gap-8">

        <!-- LEFT: HOUSE IMAGE (blue dwelling) -->
        <div class="flex-1 flex justify-center lg:justify-end order-1 lg:order-1 w-full">
            <div class="relative group max-w-xs">
                <div class="absolute inset-0 bg-blue-300/40 rounded-full blur-3xl group-hover:bg-blue-300/60 transition-all duration-700"></div>
                <!-- house svg – blue variant -->
                <svg class="relative w-44 h-44 sm:w-52 sm:h-52 md:w-60 md:h-60 lg:w-64 lg:h-64 mx-auto drop-shadow-2xl" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- main walls: slate blue -->
                    <rect x="22" y="42" width="56" height="45" fill="#3B82F6" rx="6" ry="6" />
                    <!-- roof: dark blue -->
                    <polygon points="8,42 50,12 92,42" fill="#1E3A8A" stroke="#0F2C5E" stroke-width="2.5" />
                    <!-- door: deep navy -->
                    <rect x="40" y="60" width="20" height="27" fill="#0F2C5E" rx="4" ry="4" />
                    <circle cx="52" cy="73" r="3.5" fill="#FCD34D" /> <!-- door knob remains gold for contrast -->
                    <!-- window with cross: light blue / white -->
                    <rect x="58" y="48" width="14" height="14" fill="#BFDBFE" rx="3" ry="3" />
                    <line x1="58" y1="55" x2="72" y2="55" stroke="#1E40AF" stroke-width="2" />
                    <line x1="65" y1="48" x2="65" y2="62" stroke="#1E40AF" stroke-width="2" />
                    <!-- chimney: dark blue -->
                    <rect x="68" y="18" width="12" height="22" fill="#1E3A8A" rx="3" ry="3" />
                    <!-- grass tuft (kept green for subtle natural touch) -->
                    <path d="M20 87 L28 77 L36 87" stroke="#166534" stroke-width="3" fill="none" />
                </svg>
                <p class="text-center mt-3 text-blue-800 font-medium tracking-wide">🏡 blue haven</p>
            </div>
        </div>

        <!-- MIDDLE: CHANGE PASSWORD CARD (clean, blue-tinged) -->
        <div class="w-full max-w-md order-2 lg:order-2">
            <div class="bg-white/70 backdrop-blur-md p-7 sm:p-8 rounded-3xl shadow-2xl border border-white/60">
                <h2 class="text-3xl font-bold text-slate-800 mb-1">new password</h2>
                <p class="text-slate-500 text-sm mb-6">secure your account with strong passphrase</p>

                <form action="/change" method="POST" class="space-y-5">
                    @csrf

                    <!-- email -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-3 bg-white/80 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                               placeholder="hello@example.com">
                        @error('email')
                            <span class="text-sm text-rose-600 mt-1 block">{{$message}}</span>
                        @enderror
                    </div>

                    <!-- old password -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Current password</label>
                        <input type="password" name="old" required
                               class="w-full px-4 py-3 bg-white/80 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                               placeholder="••••••••">
                        @error('old')
                            <span class="text-sm text-rose-600 mt-1 block">{{$message}}</span>
                        @enderror
                         @if(!empty(Session::get('failed1')))
                            <p class="text-sm text-rose-600 mt-2 font-medium">old password is incorrect</p>
                        @endif
                    </div>

                    <!-- new password -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">New password</label>
                        <input type="password" name="new" required
                               class="w-full px-4 py-3 bg-white/80 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                               placeholder="••••••••">
                    </div>

                    <!-- confirm new password -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Confirm new password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 bg-white/80 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                               placeholder="••••••••">
                        @if(!empty(Session::get('failed')))
                            <p class="text-sm text-rose-600 mt-2 font-medium">✗ password and confirmation do not match</p>
                        @endif
                    </div>

                

                    <!-- submit button: blue gradient -->
                    <button type="submit"
                            class="w-full py-3.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.99] transition-all duration-300 text-lg">
                        update credentials
                    </button>
                </form>

                <!-- signup link -->
                <p class="text-sm text-center text-slate-500 mt-6">
                    no account yet?
                    <a href="/signup" class="text-blue-600 hover:text-blue-700 font-semibold underline decoration-blue-300 underline-offset-2 transition">join here</a>
                </p>
            </div>
        </div>

        <!-- RIGHT: CAR IMAGE (blue cruiser) -->
        <div class="flex-1 flex justify-center lg:justify-start order-3 lg:order-3 w-full">
            <div class="relative group max-w-xs">
                <div class="absolute inset-0 bg-indigo-300/40 rounded-full blur-3xl group-hover:bg-indigo-300/60 transition-all duration-700"></div>
                <!-- car svg – blue shades -->
                <svg class="relative w-44 h-44 sm:w-52 sm:h-52 md:w-60 md:h-60 lg:w-64 lg:h-64 mx-auto drop-shadow-2xl" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- main body: bright blue -->
                    <rect x="12" y="45" width="76" height="28" rx="10" fill="#2563EB" />
                    <!-- cabin / roof: darker blue -->
                    <rect x="25" y="25" width="34" height="22" rx="8" fill="#1E40AF" />
                    <!-- side windows (two) light cyan -->
                    <rect x="32" y="30" width="9" height="9" fill="#A5F3FC" rx="2" />
                    <rect x="45" y="30" width="9" height="9" fill="#A5F3FC" rx="2" />
                    <!-- wheels with hubcaps -->
                    <circle cx="28" cy="73" r="11" fill="#1E293B" />
                    <circle cx="72" cy="73" r="11" fill="#1E293B" />
                    <circle cx="28" cy="73" r="5" fill="#475569" />
                    <circle cx="72" cy="73" r="5" fill="#475569" />
                    <!-- headlights: soft yellow (still neutral) -->
                    <circle cx="80" cy="53" r="5" fill="#FDE68A" />
                    <circle cx="15" cy="53" r="5" fill="#FDE68A" />
                    <!-- tiny bumper detail -->
                    <rect x="8" y="61" width="6" height="6" fill="#0F2C5E" rx="2" />
                    <rect x="86" y="61" width="6" height="6" fill="#0F2C5E" rx="2" />
                </svg>
                <p class="text-center mt-3 text-indigo-700 font-medium tracking-wide">🚗 blue streak</p>
            </div>
        </div>
    </div>

    <!-- both images remain house (left) and car (right) – theme is now cool blue. -->
</body>
</html>