<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bookshelf</title>
</head>
<body>

    <h1>Edit Bookshelf</h1>

    <form action="/bookshelf/update/{{ $bookshelf->id }}" method="POST">

        @csrf
        @method('PUT')

        <input 
            type="text"
            name="code"
            value="{{ $bookshelf->code }}"
        >

        <br><br>

        <input 
            type="text"
            name="name"
            value="{{ $bookshelf->name }}"
        >

        <br><br>

        <button type="submit">
            Update
        </button>

    </form>

</body>
</html>