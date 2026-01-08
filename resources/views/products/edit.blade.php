<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <h1>Edit products Information</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="mt-4 border p-4 bg-light shadow-sm rounded">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">products name</label>
                <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
            </div>

            <div class="mb-3">
                <label for="store_id" class="form-label">store</label>
                <select name="store_id" class="form-control" required>
                    @foreach($stores as $store)
                    <option value="{{ $store->id }}" {{ $store->id == $product->store_id ? 'selected' : '' }}>
                        {{ $store->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">products description</label>
                <input type="text" class="form-control" name="description" value="{{ $product->description }}" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price </label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price}}" required>
            </div>


            <button type="submit" class="btn btn-primary">Update products</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

</body>
</html>