<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <h1>Edit Student</h1>
    <form action="{{ route('students.update', $student->sid) }}" method="post">
      @csrf
      @method('put')
      <label for="name">Name</label>
      <input type="text" name="name" class="form-control" 
        id="" value="{{ $student->name }}">

      <label for="gender">Gender</label>
      <input type="text" name="gender" class="form-control" 
        id="" value="{{ $student->gender }}">

      <label for="major">Major</label>
      <input type="text" name="major" class="form-control" 
        id="" value="{{ $student->major }}">

      <label for="year">Year</label>
      <input type="text" name="year" class="form-control" 
        id="" value="{{ $student->year }}">

      <input type="submit" class="btn btn-primary" value="SAVE">
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>