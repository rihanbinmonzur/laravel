<form action="{{ route('test.update', $test->id) }}" method="post">
    @csrf
    @method('PATCH')
    <div>
        <label for="">Name</label>
        <input type="text" name="name" id="name" value="{{ $test->name }}">
    </div>
    <div>
        <label for="batch_no">Batch no</label>
        <input type="text" name="batch_no" id="batch_no" value="{{ $test->batch_no }}">
    </div>
    <div>
        <label for="email">email</label>
        <input type="text" name="email" id="email" value="{{ $test->email }}">
    </div>
    <div>
        <label for="contact">Contact</label>
        <input type="text" name="contact" id="contact" value="{{ $test->contact }}">
    </div>
    <div>
        <button type="submit">Update</button>
    </div>


</form>
