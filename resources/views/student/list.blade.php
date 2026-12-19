
<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage your student records.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
            Add Student
        </a>

    </div>

    <div class="mb-5">
        <input
            type="text"
            id="studentSearch"
            placeholder="Search students by name..."
            class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-left text-sm text-gray-600">

                <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-700">

                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>

                </thead>

                <tbody id="studentTable">

                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center">
                            Loading students...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-6 flex items-center justify-between">

        <button
            id="previousBtn"
            type="button"
            disabled
            class="rounded-lg bg-gray-200 px-4 py-2 text-gray-700 font-medium disabled:opacity-40">
            Previous
        </button>

        <span id="pageInfo" class="text-sm text-gray-600">
            Page 1
        </span>

        <button
            id="nextBtn"
            type="button"
            disabled
            class="rounded-lg bg-blue-600 px-4 py-2 text-white font-medium disabled:opacity-40">
            Next
        </button>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const table = document.getElementById('studentTable');
            const searchInput = document.getElementById('studentSearch');
            const previousBtn = document.getElementById('previousBtn');
            const nextBtn = document.getElementById('nextBtn');
            const pageInfo = document.getElementById('pageInfo');

            const dataUrl = @json(route('students.data'));

            let currentPage = 1;
            let lastPage = 1;
            let search = '';

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
            }

            async function loadStudents() {

                table.innerHTML = `
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center">
                            Loading students...
                        </td>
                    </tr>
                `;

                try {

                    const url = new URL(dataUrl, window.location.origin);

                    url.searchParams.set('page', currentPage);
                    url.searchParams.set('search', search);

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load students.');
                    }

                    const result = await response.json();

                    currentPage = result.current_page;
                    lastPage = result.last_page;

                    if (result.students.length === 0) {

                        table.innerHTML = `
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        `;

                    } else {

                        table.innerHTML = result.students.map(student => {

                            return `
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        ${escapeHtml(student.name)}
                                    </td>

                                    <td class="px-6 py-4">
                                        ${escapeHtml(student.email)}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">

                                        <a href="/students/${encodeURIComponent(student.id)}"
                                           class="font-medium text-blue-600 hover:text-blue-800">
                                            View
                                        </a>

                                        <a href="/students/${encodeURIComponent(student.id)}/edit"
                                           class="ml-3 font-medium text-blue-600 hover:text-blue-800">
                                            Edit
                                        </a>

                                        <form action="/students/${encodeURIComponent(student.id)}"
                                              method="POST"
                                              class="inline ml-3"
                                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                                            <input type="hidden" name="_token" value="${escapeHtml(@json(csrf_token()))}">
                                            <input type="hidden" name="_method" value="DELETE">

                                            <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>
                            `;

                        }).join('');

                    }

                    pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

                    previousBtn.disabled = currentPage <= 1;
                    nextBtn.disabled = currentPage >= lastPage;

                } catch (error) {

                    table.innerHTML = `
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-red-600">
                                Could not load students. Please check your data route.
                            </td>
                        </tr>
                    `;

                    console.error(error);

                }

            }

            previousBtn.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    loadStudents();
                }
            });

            nextBtn.addEventListener('click', function () {
                if (currentPage < lastPage) {
                    currentPage++;
                    loadStudents();
                }
            });

            let searchTimeout;

            searchInput.addEventListener('input', function () {

                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(function () {
                    search = searchInput.value.trim();
                    currentPage = 1;
                    loadStudents();
                }, 300);

            });

            loadStudents();

        });
    </script>

</x-layouts.app>
