<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - CHMSU ICT System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,700,900&display=swap" rel="stylesheet" />

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Custom animations for the dual card */
        .slide-in-left {
            animation: slideInLeft 0.8s cubic-bezier(0.23, 1, 0.32, 1) forwards;
            opacity: 0;
            transform: translateX(-50px);
        }

        .slide-in-right {
            animation: slideInRight 0.8s cubic-bezier(0.23, 1, 0.32, 1) 0.2s forwards;
            opacity: 0;
            transform: translateX(50px);
        }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .login-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: url('{{ asset('images/bg.jpg') }}') center/cover no-repeat;
            filter: blur(6px);
            transform: scale(1.05);
        }

        .login-bg-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            background: rgba(255, 255, 255, 0.55);
            transition: background-color 0.3s ease;
        }
    </style>

</head>

<body class="font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-8">

    <!-- Blurred background image -->
    <div class="login-bg"></div>
    <div class="login-bg-overlay"></div>

    <!-- Dual Animated Card Container -->
    <div
        class="relative z-10 w-full max-w-5xl bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col md:flex-row min-h-[600px] border border-gray-100 transition-colors">

        <!-- Left Side: Branding & Info (Animated) -->
        <div
            class="w-full md:w-1/2 bg-gradient-to-br from-blue-700 to-blue-900 text-white p-12 flex flex-col justify-start pt-16 relative overflow-hidden slide-in-left">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white opacity-5 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-green-400 opacity-10 blur-3xl">
            </div>

            <div class="relative z-10 flex-1 flex flex-col">
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-xl p-0.5 overflow-hidden flex-shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="CHMSU Logo"
                            class="w-full h-full object-cover rounded-full">
                    </div>
                    <h1 class="text-4xl font-black tracking-tight leading-none text-white shadow-sm">CHMSU <br><span
                            class="text-green-400">ICT Office</span></h1>
                </div>

                <h2 class="text-4xl font-black mb-6 leading-tight">Service Request & <br>Task Management</h2>
                <p class="text-blue-100 text-lg font-medium leading-relaxed max-w-md">
                    Centralized technical assistance, event support, and automated task assignments for Carlos Hilado
                    Memorial State University.
                </p>
                <div class="mt-8">
                    <a href="https://www.facebook.com/profile.php?id=100090992196982" target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-800/40 hover:bg-blue-700/60 border border-blue-400/30 rounded-full transition-all text-sm font-semibold text-blue-100 hover:text-white group pointer-events-auto">
                        <svg class="w-4 h-4 text-[#1877F2] group-hover:brightness-110" fill="currentColor"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.988h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                clip-rule="evenodd" />
                        </svg>
                        Official Facebook Page
                    </a>
                </div>
            </div>

            <div class="absolute z-20" style="bottom: 2rem; left: 3rem;">
                <button onclick="openPrivacyModal()"
                    class="text-xs font-semibold text-blue-200 hover:text-white transition-colors flex items-center gap-2 group">
                    <svg class="w-4 h-4 text-blue-400 group-hover:text-green-400 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Terms and Agreements
                </button>
            </div>
        </div>

        <!-- Right Side: Login Form (Animated) -->
        <div
            class="w-full md:w-1/2 p-8 sm:p-12 md:p-16 flex flex-col justify-center bg-white slide-in-right relative transition-colors">
            <div class="max-w-md w-full mx-auto">
                <div class="text-center mb-10">
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight">Welcome back</h3>
                    <p class="text-sm text-gray-500 font-medium mt-2">Please enter your credentials
                        to access the
                        system.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email"
                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email
                            Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                    </path>
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                autocomplete="username"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm font-medium"
                                placeholder="name@chmsu.edu.ph">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password"
                                class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Password</label>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm font-medium"
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 transition-colors cursor-pointer">
                        <label for="remember_me" class="ml-3 block text-sm font-medium text-gray-600 cursor-pointer">
                            Keep me logged in
                        </label>
                    </div>

                    <!-- Actions -->
                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-[0_8px_20px_rgba(22,163,74,0.25)] text-sm font-black text-white bg-green-600 hover:bg-green-500 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
                            Sign in to Dashboard
                        </button>
                    </div>
                </form>


            </div>
        </div>
    </div>

    <!-- Privacy Modal -->
    <div id="privacyModal" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closePrivacyModal()">
        </div>
        <div class="fixed inset-0 overflow-y-auto z-[101]">
            <div class="flex items-center justify-center min-h-full p-4">
                <div
                    class="bg-white rounded-2xl shadow-xl max-w-2xl w-full transform transition-all relative overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-black text-gray-800 tracking-tight">Terms and Agreements</h3>
                        </div>
                        <button onclick="closePrivacyModal()"
                            class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div
                        class="p-6 md:p-8 overflow-y-auto max-h-[70vh] custom-scrollbar text-sm text-gray-600 space-y-5 leading-relaxed">
                        <p class="font-medium text-gray-800">In compliance with the <span
                                class="font-bold text-blue-700">Data Privacy Act of 2012 (Republic Act No.
                                10173)</span>, Carlos Hilado Memorial State University (CHMSU) is committed to
                            protecting your personal information and right to privacy.</p>

                        <div class="bg-blue-50/50 border border-blue-100 rounded-lg p-4">
                            <h4 class="font-bold text-gray-900 mb-2">1. Collection of Personal Information</h4>
                            <p>When you log into the CHMSU ICT System, we collect necessary organizational data
                                including your Name, Employment/Student ID, Role, Unit/Department, and Email
                                Address. We
                                also record system access logs and service request details.</p>
                        </div>

                        <div class="bg-gray-50 border border-gray-100 rounded-lg p-4">
                            <h4 class="font-bold text-gray-900 mb-2">2. Purpose of Collection</h4>
                            <p>Your data is exclusively used for identity verification, tracking service requests,
                                routing technical assistance, notifying you of ticket status updates, and
                                maintaining
                                official University operational records.</p>
                        </div>

                        <div class="bg-gray-50 border border-gray-100 rounded-lg p-4">
                            <h4 class="font-bold text-gray-900 mb-2">3. Data Protection</h4>
                            <p>We implement strict security measures to prevent unauthorized access. Your data is
                                not
                                sold, rented, or externally shared with third parties without your explicit consent,
                                except when required by Philippine Law.</p>
                        </div>

                        <p class="text-xs text-gray-500 mt-6 pt-4 border-t border-gray-100">By continuing to use
                            this
                            system, you acknowledge and consent to our processing of your personal information
                            strictly
                            for these official institutional purposes.</p>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
                        <button onclick="closePrivacyModal()"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm transition-colors text-sm">
                            I Understand
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPrivacyModal() {
            document.getElementById('privacyModal').classList.remove('hidden');
        }
        function closePrivacyModal() {
            document.getElementById('privacyModal').classList.add('hidden');
        }
    </script>
</body>

</html>