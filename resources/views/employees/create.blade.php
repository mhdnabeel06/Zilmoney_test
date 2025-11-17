<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create</title>
</head>
<body>
    <h1>Create Employee</h1>
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name') }}">
        <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}">
        <label>Willing to Work</label>
        <select name="willing_to_work">
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>
        <h4>Languages Known:</h4>
        @foreach($languages as $lang)
            <input type="checkbox" name="languages[]" value="{{ $lang->id }}"> {{ $lang->language_name }} <br>
        @endforeach
        <button type="submit">Save</button>
    </form>
    <a href="{{ route('employees.index') }}">Back</a>

</body>
</html>