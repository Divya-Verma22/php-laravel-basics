<h2>Create Role</h2>

<form action="{{ route('roles.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Enter role name">

    <br><br>

    <textarea name="description" placeholder="Enter description"></textarea>

    <br><br>

    <button type="submit">Save Role</button>
</form>