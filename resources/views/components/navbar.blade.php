<nav class="bg-gray-900 text-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">

        <a href="{{ route('dashboard') }}"
           class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex items-center gap-5">

            <a href="{{ route('students.index') }}"
               class="hover:text-blue-300">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="hover:text-blue-300">
                Courses
            </a>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
