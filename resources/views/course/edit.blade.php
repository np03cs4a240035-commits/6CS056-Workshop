
<x-layouts.app title="Edit Course">

    <div class="max-w-2xl mx-auto">

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                Edit Course
            </h1>

            <p class="text-sm text-gray-500 mb-6">
                Update the course information below.
            </p>

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">

                @csrf
                @method('PUT')

                @include('course._form')

                <div class="flex flex-col sm:flex-row gap-3 pt-4">

                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-white font-semibold hover:bg-blue-700 transition">
                        Update Course
                    </button>

                    <a href="{{ route('courses.show', $course) }}"
                        class="text-center rounded-lg bg-gray-200 px-5 py-2.5 text-gray-700 font-semibold hover:bg-gray-300 transition">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
