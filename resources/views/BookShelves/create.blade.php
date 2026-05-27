<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bookshelf</title>
</head>
<body>

    <h1>Tambah Bookshelf</h1>

    <form action="/bookshelf/store" method="POST">

        @csrf

        <input type="text" name="code" placeholder="Kode Rak">

        <br><br>

        <input type="text" name="name" placeholder="Nama Rak">

        <br><br>

        <button type="submit">
            Simpan
        </button>

    </form>

</body>
</html>