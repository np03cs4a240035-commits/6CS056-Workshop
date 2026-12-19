<x-layouts.app title="Dashboard">

    <div class="max-w-4xl mx-auto mt-8">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                Welcome to Your Dashboard!
            </h1>

            <p class="text-gray-600 mb-3">
                Hello, {{ auth()->user()->name }}
            </p>

            <p class="text-gray-600 mb-6">
                Email: {{ auth()->user()->email }}
            </p>

            <div class="flex gap-4 flex-wrap">

                <a href="{{ route('students.index') }}"
                   class="rounded-lg bg-blue-600 px-5 py-3 text-white">
                    Manage Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="rounded-lg bg-green-600 px-5 py-3 text-white">
                    Manage Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
