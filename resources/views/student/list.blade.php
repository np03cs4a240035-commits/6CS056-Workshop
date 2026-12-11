<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let studentController = null;
        let studentSearchTimeout;

        const studentDataUrl = @json(route('students.data'));

        // Escape text before inserting it into HTML.
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        // Load student data using Fetch API.
        async function loadStudents(page = 1) {

            // Abort the previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController.
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {

                const response = await fetch(
                    `${studentDataUrl}?${params.toString()}`,
                    {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                // Check response status.
                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                // Convert response into JSON.
                const data = await response.json();

                // Update pagination state.
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Render student rows.
                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                // Update pagination controls.
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5">
                            Error loading students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Convert student data into HTML table rows.
        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {

                const id = Number(student.id);

                studentTableRows += `
                    <tr>
                        <td>${id}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>

                        <td>
                            <a href="/students/${id}">View</a>

                            <a href="/students/${id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update Previous and Next buttons.
        function updateStudentPagination(current, last) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            // Disable Previous on page 1.
            previousButton.disabled = current === 1;

            // Disable Next on the last page.
            nextButton.disabled = current === last;

            // Display current page.
            pageLabel.textContent = `Page ${current} of ${last}`;
        }

        // Load first page when the page opens.
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

            // Next button.
            document.querySelector('#student-next')
                .addEventListener('click', function () {

                    if (currentStudentPage < lastStudentPage) {
                        loadStudents(currentStudentPage + 1);
                    }
                });

            // Previous button.
            document.querySelector('#student-previous')
                .addEventListener('click', function () {

                    if (currentStudentPage > 1) {
                        loadStudents(currentStudentPage - 1);
                    }
                });

            // Debounced student search.
            document.querySelector('#student-search')
                .addEventListener('input', function () {

                    clearTimeout(studentSearchTimeout);

                    studentSearchTimeout = setTimeout(function () {

                        // Searching always starts from page 1.
                        loadStudents(1);

                    }, 300);
                });
        });
    </script>

</x-layouts.app>