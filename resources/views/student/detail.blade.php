
<x-layouts.app title="Student Details">

    <div class="max-w-4xl mx-auto">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-900 mb-6">
                Student Details
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-gray-500 mb-1">Name</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Email</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Phone</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->phone ?? 'Not provided' }}
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-8">

                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center rounded-lg bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 font-medium">
                    Back
                </a>

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 font-medium">
                    Edit Student
                </a>

            </div>

        </div>
    </div>

</x-layouts.app>
