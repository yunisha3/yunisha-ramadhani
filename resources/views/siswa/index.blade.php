<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
   <div class="container">
    <h3>Data Siswa</h3>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Kelas_id</th>
          <th scope="col">Nis</th>
           <th scope="col">Nama Siswa</th>
          <th scope="col">Jenis kelamin</th>
          <th scope="col">Jurusan</th>
          <th scope="col">Tanggal Lahir</th>
          <th scope="col">Alamat</th>
          <th scope="col">Email</th>
          <th scope="col">No Telepon</th>
       

          <th scope="col">Aksi</th>
        </tr>
      </thead>

      <tbody>
        @foreach ($data as $kelas)
        <tr>
          <th scope="row">{{ $loop->iteration }}</th>
           <td>{{ $kelas->kelas_id }}</td>
            <td>{{ $kelas->nis }}</td>
          <td>{{ $kelas->nama_siswa }}</td>
          <td>{{ $kelas->jenis_kelamin }}</td>
          <td>{{ $kelas->jurusan }}</td>
          <td>{{ $kelas->tanggal_lahir }}</td>
          <td>{{ $kelas->alamat }}</td>
          <td>{{ $kelas->email }}</td>
          <td>{{ $kelas->no_telepon }}</td>

          <td>
            <a href="{{ route('siswa.edit', $kelas->id) }}" class="btn btn-warning btn-sm">Ubah</a>
            <a href="{{ route('siswa.destroy', $kelas->id) }}" class="btn btn-danger btn-sm">Hapus</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>