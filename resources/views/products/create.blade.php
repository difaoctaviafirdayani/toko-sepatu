<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Produk Baru</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label>Brand</label>
            <input type="text" name="brand" value="{{ old('brand') }}">
            @error('brand') <div class="error">{{ $message }}</div> @enderror

            <label>Kategori</label>
            <select name="category">
                <option value="">Pilih Kategori</option>
                <option value="sneakers" {{ old('category') == 'sneakers' ? 'selected' : '' }}>Sneakers</option>
                <option value="boots" {{ old('category') == 'boots' ? 'selected' : '' }}>Boots</option>
                <option value="sandals" {{ old('category') == 'sandals' ? 'selected' : '' }}>Sandals</option>
                <option value="formal" {{ old('category') == 'formal' ? 'selected' : '' }}>Formal</option>
            </select>
            @error('category') <div class="error">{{ $message }}</div> @enderror

            <label>Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}">
            @error('price') <div class="error">{{ $message }}</div> @enderror

            <label>Stok</label>
            <input type="number" name="stock" value="{{ old('stock') }}">
            @error('stock') <div class="error">{{ $message }}</div> @enderror

            <label>Foto Produk</label>
            <input type="file" name="image" accept="image/*">
            @error('image') <div class="error">{{ $message }}</div> @enderror

            <label>Deskripsi (Opsional)</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>

            <button type="submit" class="btn-submit">Simpan Produk</button>
        </form>

        <a href="{{ route('products.index') }}" class="back-link">← Kembali ke daftar produk</a>
    </div>
</body>
</html>