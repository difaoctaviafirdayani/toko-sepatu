<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Sepatu</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #F97316;
            --orange-dark: #ea6c0a;
            --black: #111111;
            --gray-light: #f4f4f4;
            --white: #ffffff;
            --danger: #e11d48;
            --success: #16a34a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--gray-light);
            color: var(--black);
            min-height: 100vh;
        }

        /* NAVBAR */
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
            letter-spacing: 1px;
        }

        .navbar-brand span { color: var(--orange); }

        .navbar-right {
            font-size: 13px;
            color: #888;
        }

        /* CONTAINER */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 36px 40px;
        }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            background: #dcfce7;
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        /* HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 28px;
        }

        .page-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: 0.5px;
            line-height: 1;
        }

        .page-subtitle {
            color: #888;
            font-size: 14px;
            margin-top: 4px;
        }

        .btn-add {
            background: var(--orange);
            color: var(--white);
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.2s;
        }

        .btn-add:hover { background: var(--orange-dark); }

        /* SEARCH */
        .search-panel {
            background: var(--white);
            padding: 18px 20px;
            border-radius: 12px;
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            align-items: center;
        }

        .search-input {
            flex: 1;
            border: 1.5px solid #e5e5e5;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            font-family: 'Barlow', sans-serif;
            outline: none;
            transition: border 0.2s;
        }

        .search-input:focus { border-color: var(--orange); }

        .search-select {
            border: 1.5px solid #e5e5e5;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            font-family: 'Barlow', sans-serif;
            outline: none;
            background: white;
            min-width: 160px;
        }

        .search-select:focus { border-color: var(--orange); }

        .btn-search {
            background: var(--orange);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-size: 14px;
            font-family: 'Barlow', sans-serif;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-search:hover { background: var(--orange-dark); }

        .btn-reset {
            background: #f0f0f0;
            color: #555;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 14px;
            font-family: 'Barlow', sans-serif;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn-reset:hover { background: #e0e0e0; }

        /* STATS */
        .stats-bar {
            margin-bottom: 20px;
            font-size: 13px;
            color: #888;
        }

        .stats-bar strong { color: var(--black); }

        /* PRODUCT GRID */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: var(--white);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 6px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.11);
        }

        /* IMAGE */
        .product-image-wrap {
            position: relative;
            height: 220px;
            background: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            overflow: hidden;
        }

        .product-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s;
        }

        .product-card:hover .product-image-wrap img {
            transform: scale(1.04);
        }

        .no-image {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ccc;
            font-size: 13px;
            gap: 8px;
            width: 100%;
            height: 100%;
        }

        /* BADGES */
        .category-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--orange);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Barlow Condensed', sans-serif;
        }

        .stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.55);
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .stock-badge.low { background: rgba(225, 29, 72, 0.85); }

        /* CARD BODY */
        .card-body { padding: 16px; }

        .card-brand {
            color: #888;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .card-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .card-price {
            color: var(--orange);
            font-weight: 700;
            font-size: 18px;
            font-family: 'Barlow Condensed', sans-serif;
        }

        /* CARD ACTIONS */
        .card-actions {
            display: flex;
            gap: 8px;
            padding: 12px 16px;
            border-top: 1px solid #f0f0f0;
        }

        .btn-edit {
            flex: 1;
            padding: 9px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            background: #fff7ed;
            color: var(--orange);
            border: 1.5px solid #fed7aa;
            transition: background 0.2s;
            font-family: 'Barlow', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-edit:hover { background: #ffedd5; }

        .btn-delete {
            flex: 1;
            padding: 9px;
            border-radius: 8px;
            font-size: 13px;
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

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 80px 20px;
            color: #aaa;
        }

        .empty-state .icon { font-size: 48px; margin-bottom: 16px; }
        .empty-state h3 { font-size: 18px; color: #555; margin-bottom: 8px; }

        /* PAGINATION */
        .pagination-wrap {
            margin-top: 32px;
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">Toko Sepatu</div>
</nav>

<div class="container">

    <?php if(session('success')): ?>
        <div class="alert"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <div class="page-title">Product Management</div>
            <div class="page-subtitle">Kelola semua produk sepatu</div>
        </div>
        <a href="<?php echo e(route('products.create')); ?>" class="btn-add">+ Add Product</a>
    </div>

    
    <form method="GET" action="<?php echo e(route('products.index')); ?>">
        <div class="search-panel">
            <input type="text" class="search-input" name="search"
                   placeholder="Cari nama atau brand..."
                   value="<?php echo e(request('search')); ?>">
            <select name="category" class="search-select">
                <option value="all">Semua Kategori</option>
                <option value="sneakers" <?php echo e(request('category') == 'sneakers' ? 'selected' : ''); ?>>Sneakers</option>
                <option value="boots"    <?php echo e(request('category') == 'boots'    ? 'selected' : ''); ?>>Boots</option>
                <option value="sandals"  <?php echo e(request('category') == 'sandals'  ? 'selected' : ''); ?>>Sandals</option>
                <option value="formal"   <?php echo e(request('category') == 'formal'   ? 'selected' : ''); ?>>Formal</option>
            </select>
            <button type="submit" class="btn-search">Cari</button>
            <?php if(request('search') || (request('category') && request('category') !== 'all')): ?>
                <a href="<?php echo e(route('products.index')); ?>" class="btn-reset">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="stats-bar">
        Menampilkan <strong><?php echo e($products->count()); ?></strong> dari <strong><?php echo e($products->total()); ?></strong> produk
    </div>

    
    <div class="product-grid">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="product-card" onclick="window.location='<?php echo e(route('products.show', $product)); ?>'" style="cursor:pointer">

                <div class="product-image-wrap">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>">
                    <?php else: ?>
                        <div class="no-image">
                            <span>👟</span>
                            <span>No Image</span>
                        </div>
                    <?php endif; ?>
                    <span class="category-badge"><?php echo e($product->category); ?></span>
                    <span class="stock-badge <?php echo e($product->stock <= 3 ? 'low' : ''); ?>">
                        Stok: <?php echo e($product->stock); ?>

                    </span>
                </div>

                <div class="card-body">
                    <div class="card-brand"><?php echo e($product->brand); ?></div>
                    <div class="card-name"><?php echo e($product->name); ?></div>
                    <div class="card-price">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
                </div>

                <div class="card-actions" onclick="event.stopPropagation()">
                    <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn-edit">Edit</a>
                    <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST"
                          style="flex:1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <div class="icon">👟</div>
                <h3>Belum ada produk</h3>
                <p>Mulai tambahkan produk sepatu pertamamu</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="pagination-wrap">
        <?php echo e($products->withQueryString()->links()); ?>

    </div>

</div>
</body>
</html><?php /**PATH C:\laravel\toko-sepatu\resources\views/products/index.blade.php ENDPATH**/ ?>