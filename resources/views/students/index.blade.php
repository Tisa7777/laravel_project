<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Index</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>

<body>
  <div class="container">
    <h1>Student Index</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary">Add New</a>
    <table class="table table-hover">
      <thead class="table table-primary">
        <tr>
          <th>SID</th>
          <th>Name</th>
          <th>Gender</th>
          <th>Major</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table">
        @foreach ($students as $s)
          <tr>
            <td>{{ $s->sid }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->gender }}</td>
            <td>{{ $s->major }}</td>
            <td>
              <a href="{{ route('students.show', $s->sid) }}" class="btn btn-primary">View</a>
              <a href="{{ route('students.edit', $s->sid) }}" class="btn btn-secondary">Edit</a>
              <form id="delete-form-{{ $s->sid }}" method="POST"
                action="{{ route('students.destroy', $s->sid) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $s->sid }})">
                  Delete
                </button>
              </form>

            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $students->links('pagination::bootstrap-5') }}
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function confirmDelete(itemId) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Confirm Delete'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('delete-form-' + itemId).submit();
        }
      });
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <!-- End of JS -->
</body>

</html>