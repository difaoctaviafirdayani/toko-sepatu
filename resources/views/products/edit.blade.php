<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .container { max-width: 640px; margin: 40px auto; background: white; padding: 32px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h1 { font-size: 22px; margin-bottom: 24px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #444; }
        input, select, textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .error { color: #e11d48; font-size: 12px; margin-top: -12px; margin-bottom: 12px; }
        .btn-submit {
            background: #f97316;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .back-link { display: block; margin-top: 14px; text-align: center; color: #f97316; text-decoration: none; font-size: 14px; }
        .current-image { margin-bottom: 12px; }
        .current-image img { width: 120px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Produk</h1>

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label>Brand</label>
            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}">
            @error('brand') <div class="error">{{ $message }}</div> @enderror

            <label>Kategori</label>
            <select name="category">
                @foreach(['sneakers', 'boots', 'sandals', 'formal'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>
                        {{ ucfirst($cat) }}
                    </option>
                @endforeach
            </select>
            @error('category') <div class="error">{{ $message }}</div> @enderror

            <label>Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">
            @error('price') <div class="error">{{ $message }}</div> @enderror

            <label>Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
            @error('stock') <div class="error">{{ $message }}</div> @enderror

            <label>Foto Produk (Kosongkan jika tidak ingin mengganti)</label>
            @if($product->image)
                <div class="current-image">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image">
                    <p style="font-size:12px;color:#888;margin-top:4px">Foto saat ini</p>
                </div>
            @endif
            <input type="file" name="image" accept="image/*">
            @error('image') <div class="error">{{ $message }}</div> @enderror

            <label>Deskripsi (Opsional)</label>
            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

            <button type="submit" class="btn-submit">Update Produk</button>
        </form>

        <a href="{{ route('products.index') }}" class="back-link">← Kembali ke daftar produk</a>
    </div>
</body>
</html>