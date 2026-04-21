<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Student List</h2>
<a href="/students/create" class="btn btn-primary mb-3">Add Student</a>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Year</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

@foreach($students as $student)
<tr>
<td>{{$student->student_id}}</td>
<td>{{$student->full_name}}</td>
<td>{{$student->course}}</td>
<td>{{$student->year_level}}</td>
<td>{{$student->email}}</td>
<td>
<a href="/students/{{$student->id}}/edit" class="btn btn-warning">Edit</a>

<form action="/students/{{$student->id}}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button class="btn btn-danger">Delete</button>
</form>
</td>
</tr>
@endforeach
</table>

</body>
</html>