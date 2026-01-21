<!DOCTYPE html>
<html>
<head>
  <title>Items</title>
</head>
<body>
  <h1>Items</h1>

  @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
  @endif

  <a href="/items/create">+ Add Item</a>

  <ul>
    @forelse($items as $item)
      <li>{{ $item->name }} — Stock: {{ $item->stock }}</li>
    @empty
      <li>No items yet</li>
    @endforelse
  </ul>
</body>
</html>
