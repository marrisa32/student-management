<body class="container mt-5">
<h2>Edit Student</h2>

<form action="/students/{{$student->id}}" method="POST">
@csrf
@method('PUT')

<input class="form-control mb-2" name="student_id" value="{{$student->student_id}}">
<input class="form-control mb-2" name="full_name" value="{{$student->full_name}}">
<input class="form-control mb-2" name="course" value="{{$student->course}}">
<input class="form-control mb-2" name="year_level" value="{{$student->year_level}}">
<input class="form-control mb-2" name="email" value="{{$student->email}}">

<button class="btn btn-primary">Update</button>
</form>
</body>