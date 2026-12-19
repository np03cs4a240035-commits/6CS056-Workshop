11<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
            Add Course
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm text-gray-600">
                <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-700">
                    <tr>
                        <th class="px-6 py-4">Course Name</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-200 transition hover:bg-gray-50">
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="font-medium text-blue-600 hover:text-blue-800">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="ml-3 font-medium text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST" class="inline ml-3">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this course?')"
                                        class="font-medium text-red-600 hover:text-red-800">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $courses->links() }}
    </div>

</x-layouts.app>
