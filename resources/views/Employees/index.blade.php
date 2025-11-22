<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List</title>
</head>
<body>
    <h1>Employee List</h1>
    <ul>
        <form action="{{ route('employees.index') }}" method="GET">
            @csrf
            <li>
                @foreach ($employees as $employee)
                    <li>{{ $employee->first_name }} {{ $employee->last_name }} - Willing to Work: {{ $employee->willing_to_work }} - Languages Known: {{ implode(', ', $employee->languages_known) }}</li>
                @endforeach
            </li>
            {{-- <button type="submit">Refresh List</button> --}}
        </form>
        
    </ul>
</body>
</html>