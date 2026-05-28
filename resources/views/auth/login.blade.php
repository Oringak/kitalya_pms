<x-guest-layout>
    <div class="flex flex-col md:flex-row w-full h-auto">

        <!-- Left panel -->
        <div class="md:w-1/2 w-full bg-gradient-to-b from-blue-700 to-blue-800 flex flex-col items-center justify-center p-12 text-white">
            <img src="{{ asset('images/uganda_prisons_logo.png') }}" alt="Uganda Prisons Service Logo" class="w-48 mb-8">
            <h1 class="text-5xl font-bold text-center leading-tight tracking-wide">
                UG PRISON FARM KITALYA<br>MANAGEMENT SYSTEM
            </h1>
        </div>

        <!-- Right panel -->
        <div class="md:w-1/2 w-full bg-yellow-200 p-10 md:p-20 flex flex-col justify-center">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email or Username -->
                <div class="mb-8">
                    <label for="login" class="block text-4xl font-bold text-blue-700 mb-4">Email or Username</label>
                    <input id="login" type="text" name="login" placeholder="Enter your email or username"
                        class="w-full bg-gray-100 text-gray-800 p-6 rounded-md focus:outline-none text-3xl"
                        required autofocus autocomplete="username">
                </div>

                <!-- Password -->
                <div class="mb-8">
                    <label for="password" class="block text-4xl font-bold text-blue-700 mb-4">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password"
                        class="w-full bg-gray-100 text-gray-800 p-6 rounded-md focus:outline-none text-3xl" required>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center mb-8">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-400 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <label for="remember_me" class="ml-3 text-3xl font-bold text-blue-700">Remember me</label>
                </div>

                <!-- Forgot Password + Login Button -->
                <div class="flex items-center justify-between mb-8">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="underline text-3xl font-bold text-blue-700 hover:text-red-600 transition duration-300">
                            Forgot Password?
                        </a>
                    @endif

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-6 px-16 rounded-md text-4xl transition duration-300 transform hover:scale-105">
                        LOGIN
                    </button>
                </div>

                <!-- Register link -->
                <p class="text-center text-3xl font-bold text-blue-700">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                       class="text-blue-700 hover:text-red-600 font-bold transition duration-300">
                        Register
                    </a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
