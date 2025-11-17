<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test</title>
</head>
<body>
    <h1>Employees</h1>
    <a href="{{ route('employees.create') }}">Add Employee</a>
    @if(session('success'))<p>{{ session('success') }}</p>@endif
    <table border="1">
    <tr>
        <th>Name</th>
        <th>Willing to Work</th>
        <th>Languages Known</th>
        <th>Actions</th>
    </tr>
    @foreach($employees as $emp)
    <tr>
        <td>{{ $emp->full_name }}</td>
        <td>{{ $emp->willing_to_work ? 'Yes' : 'No' }}</td>
        <td>{{ $emp->languages->pluck('language_name')->join(', ') }}</td>
        <td>
            <a href="{{ route('employees.edit', $emp->id) }}">Edit</a>
            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button>Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
    </table>

</body>
</html>