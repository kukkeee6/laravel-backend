<!DOCTYPE html>
<html>
<head>
  <title>Add Item</title>
</head>
<body>
  <h1>Add Item</h1>

  @if($errors->any())
    <ul style="color:red">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="/items">
    @csrf

    <div>
      <label>Name</label><br>
      <input type="text" name="name" required>
    </div>

    <div>
      <label>Stock</label><br>
      <input type="number" name="stock" min="0" value="0" required>
    </div>

    <button type="submit">Save</button>
  </form>

  <p><a href="/items">Back</a></p>
</body>
</html>
