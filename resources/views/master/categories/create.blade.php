<form action="{{ route('categories.store') }}" method="POST">
  @csrf
  <div>
    <label for="name">Category Name</label>
    <input type="text" name="name" id="name" required>
  </div>

  <div>
    <label for="description">Description</label>
    <textarea name="description" id="description"></textarea>
  </div>

  <button type="submit">Save</button>
</form>
