<body class="container mt-5">
<h2>Add Student</h2>

<form action="/students" method="POST">
@csrf

<input class="form-control mb-2" name="student_id" placeholder="Student ID">
<input class="form-control mb-2" name="full_name" placeholder="Full Name">
<input class="form-control mb-2" name="course" placeholder="Course">
<input class="form-control mb-2" name="year_level" placeholder="Year Level">
<input class="form-control mb-2" name="email" placeholder="Email">

<button class="btn btn-success">Save</button>
</form>
</body>