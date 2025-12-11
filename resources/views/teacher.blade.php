<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="p-5">
    <table class="table">
        <a href="{{ route('teacher/create') }}" class="btn btn-primary">Add Teacher</a>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Skill</th>
            <th>Salary</th>
            <th>Date Of Birth</th>
            <th>Action</th>
        </tr>
            @foreach ($teachers as $teacher)
            <tr>
                <td>{{ $teacher->id }}</td>
                <td>{{ $teacher->full_name }}</td>
                <td>{{ $teacher->gender }}</td>
                <td>{{ $teacher->skill }}</td>
                <td>$ {{ $teacher->salary }}</td>
                <td>{{ $teacher->dob }}</td>
                <td>
                    <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('teachers.destroy', $teacher->id) }}" class="btn btn-danger">Delete</a>   
                </td>
            </tr>
            @endforeach
    </table>
</body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>