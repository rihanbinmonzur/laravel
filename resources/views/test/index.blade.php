<a href="{{ route('test.create') }}">Add New</a>
<table border="1">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Batch</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    @forelse ($data as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->batch_no }}</td>
            <td>{{ $d->contact }}</td>
            <td>{{ $d->email }}</td>
            <td>
                <a href="{{ route('test.edit', $d->id) }}">update</a>

                <form action="{{ route('test.destroy', $d->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </td>

        </tr>

    @empty
        <tr>
            <td>No data found</td>
        </tr>
    @endforelse
</table>
