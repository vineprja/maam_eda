<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 50px auto; padding: 20px; }
        h1 { margin-bottom: 20px; }
        .btn { display: inline-block; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; border: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-warning { background-color: #ffc107; color: #212529; }
        .btn-danger { background-color: #dc3545; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; font-weight: bold; }
        tr:hover { background-color: #f5f5f5; }
        .price { font-weight: bold; color: #28a745; }
        .stock-low { color: #dc3545; font-weight: bold; }
        .stock-ok { color: #28a745; font-weight: bold; }
        .alert { padding: 15px; background-color: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 20px; }
        .actions { display: flex; gap: 5px; }
    </style>
</head>
<body>
    <h1>All Products</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('products.create') }}" class="btn btn-primary">➕ Create New Product</a>
    <a href="{{ route('categories.create') }}" class="btn btn-success">📁 Create New Category</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ $product->category->name }}</td>
                    <td class="price">${{ number_format($product->price, 2) }}</td>
                    <td class="{{ $product->stock < 10 ? 'stock-low' : 'stock-ok' }}">{{ $product->stock }}</td>
                    <td>{{ $product->description ?? 'N/A' }}</td>
                    <td>{{ $product->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="actions">
                            <!-- EDIT BUTTON -->
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">✏️ Edit</a>

                            <!-- DELETE BUTTON -->
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">No products found!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>