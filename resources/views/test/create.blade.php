<form action="{{route('test.store')}}" method="post">
@csrf
<div>
    <label for="">Name</label>
    <input type="text" name="name" id="name">
</div>
<div>
    <label for="batch_no">Batch no</label>
    <input type="text" name="batch_no" id="batch_no">
</div>
<div>
    <label for="email">email</label>
    <input type="text" name="email" id="email">
</div>
<div>
    <label for="contact">Contact</label>
    <input type="text" name="contact" id="contact">
</div>
<div>
    <button type="submit">Save</button>
</div>


</form>
