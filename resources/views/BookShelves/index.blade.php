<h1>Data Bookshelf</h1>

<a href="{{ route('bookshelves.create') }}">
    Tambah Data

    
</a>

@foreach($bookshelves as $bookshelf)
    <p>
        {{ $bookshelf->name }} -
        {{ $bookshelf->location }}
    </p>
@endforeach