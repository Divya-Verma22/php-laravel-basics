<h2>Edit Role</h2>

<form action="{{ route('roles.update', $role->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Role Name:</label>
    <input type="text" name="name" value="{{ $role->name }}">

    <br><br>

    <label>Description:</label>
    <textarea name="description">{{ $role->description }}</textarea>

    <br><br>

    <button type="submit">Update Role</button>
</form>

<a href="{{ route('roles.index') }}">Back</a>