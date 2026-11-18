
<x-layouts.app title="Students">

    <div class="container">

        <div class="page-header">
            <h1>Students</h1>

            <a href="{{ route('students.create') }}" class="btn btn-primary">
                + Create Student
            </a>
        </div>

        <div class="table-container">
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

                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>

                            <td class="actions">
                                <a href="{{ route('students.show', $student) }}"
                                   class="btn btn-info">
                                    View
                                </a>

                                <a href="{{ route('students.edit', $student) }}"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('students.destroy', $student)"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-layouts.app>
