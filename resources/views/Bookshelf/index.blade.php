<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookshelf</title>
</head>
<body>

    <h1>Bookshelf</h1>

    <a href="/bookshelf/create">
        Tambah Data
    </a>

    <br><br>

    @foreach ($bookshelves as $shelf)

        <p>Code rak buku : {{ $shelf->code }}</p>

        <p>Nama rak buku : {{ $shelf->name }}</p>

        <a href="/bookshelf/edit/{{ $shelf->id }}">
            Edit
        </a>

        <form action="/bookshelf/delete/{{ $shelf->id }}" method="POST">

            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus
            </button>

        </form>

        <hr>

    @endforeach

</body>
</html>