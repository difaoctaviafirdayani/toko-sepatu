<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #F97316;
            --orange-dark: #ea6c0a;
            --black: #111111;
            --gray-light: #f4f4f4;
            --white: #ffffff;
            --danger: #e11d48;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--gray-light);
            min-height: 100vh;
        }

        .navbar {
            background: var(--black);
            padding: 0 40px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--white);
        }

        .navbar-brand span { color: var(--orange); }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            transition: color 0.2s;
        }

        .back-link:hover { color: var(--orange); }

        .detail-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* IMAGE SIDE */
        .detail-image {
            background: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            min-height: 400px;
        }

        .detail-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            max-height: 360px;
        }

        .no-image {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            color: #ccc;
            font-size: 14px;
        }

        .no-image span:first-child { font-size: 64px; }

        /* INFO SIDE */
        .detail-info {
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .category-badge {
            display: inline-block;
            background: var(--orange);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Barlow Condensed', sans-serif;
            width: fit-content;
        }

        .product-brand {
            color: #888;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--black);
        }

        .product-price {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--orange);
        }

        .divider {
            height: 1px;
            background: #f0f0f0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .info-label {
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.4px;
        }

        .info-value {
            font-weight: 700;
            color: var(--black);
        }

        .stock-ok { color: #16a34a; }
        .stock-low { color: var(--danger); }

        .description-section { display: flex; flex-direction: column; gap: 8px; }

        .description-label {
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.4px;
        }

        .description-text {
            font-size: 14px;
            color: #444;
            line-height: 1.7;
        }

        /* ACTION BUTTONS */
        .detail-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .btn-edit {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            background: #fff7ed;
            color: var(--orange);
            border: 1.5px solid #fed7aa;
            transition: background 0.2s;
            font-family: 'Barlow', sans-serif;
        }

        .btn-edit:hover { background: #ffedd5; }

        .btn-delete {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            background: #fff1f2;
            color: var(--danger);
            border: 1.5px solid #fecdd3;
            transition: background 0.2s;
            font-family: 'Barlow', sans-serif;
            width: 100%;
        }

        .btn-delete:hover { background: #ffe4e6; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">Toko Sepatu</div>
</nav>

<div class="container">
    <a href="{{ route('products.index') }}" class="back-link">← Kembali ke daftar produk</a>

    <div class="detail-card">

        {{-- Gambar --}}
        <div class="detail-image">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="no-image">
                    <span>👟</span>
                    <span>No Image</span>
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="detail-info">
            <span class="category-badge">{{ $product->category }}</span>

            <div>
                <div class="product-brand">{{ $product->brand }}</div>
                <div class="product-name">{{ $product->name }}</div>
            </div>

            <div class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>

            <div class="divider"></div>

            <div class="info-row">
                <span class="info-label">Stok</span>
                <span class="info-value {{ $product->stock <= 3 ? 'stock-low' : 'stock-ok' }}">
                    {{ $product->stock }} unit
                    @if($product->stock <= 3)
                        (Stok menipis)
                    @endif
                </span>
            </div>

            <div class="divider"></div>

            <div class="description-section">
                <div class="description-label">Deskripsi</div>
                <div class="description-text">
                    {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                </div>
            </div>

            <div class="divider"></div>

            <div class="detail-actions">
                <a href="{{ route('products.edit', $product) }}" class="btn-edit">Edit Produk</a>
                <form action="{{ route('products.destroy', $product) }}" method="POST"
                      style="flex:1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">Hapus</button>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>