<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-12">
                <h2>Create Teacher</h2>
            </div>
        </div>
        <form action="{{ route('teachers.update',$teacher->id) }}" method="post">
            @csrf
            @method('POST')
            <div class="row">
                <div class="col-6">
                    <label for="">Full Name</label>
                    <input type="text" value="{{ $teacher->full_name }}" name="full_name" id="" class="form-control">
                </div>
                <div class="col-6">
                    <label for="">Gender</label>
                    <input type="text" value="{{ $teacher->gender }}" name="gender" id="" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <label for="">Skill</label>
                    <input type="text" value="{{ $teacher->skill }}" name="skill" id="" class="form-control">
                </div>
                <div class="col-6">
                    <label for="">Date Of Birth</label>
                    <input type="date" value="{{ $teacher->dob }}" name="dob" id="" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <label for="">Salary</label>
                    <input type="number" value="{{ $teacher->salary }}" name="salary" id="" class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Create</button>
        </form>
    </div>
</body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>