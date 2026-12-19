
<x-layouts.app title="Register">

    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

        <h1 class="text-2xl font-bold text-gray-900 text-center mb-6">
            Create Account
        </h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name
                </label>

                <input type="text" name="name" id="name"
                    value="{{ old('name') }}" required
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input type="email" name="email" id="email"
                    value="{{ old('email') }}" required
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input type="password" name="password" id="password" required
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input type="password" name="password_confirmation"
                    id="password_confirmation" required
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700 transition focus:ring-2 focus:ring-blue-300">
                Register
            </button>

        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}"
                class="text-blue-600 font-medium hover:text-blue-800 hover:underline">
                Login
            </a>
        </p>

    </div>

</x-layouts.app>
