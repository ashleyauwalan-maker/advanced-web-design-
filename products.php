<?php
// ShopMart - Product Listing (READ)
// BIT3208 CAT 2 | Week 6 | Stephen Otiende | BBIT/2018/36596

include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopMart – Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center shadow">
        <h1 class="text-2xl font-bold tracking-wide">🛒 ShopMart</h1>
        <div class="space-x-4 text-sm">
            <a href="products.php" class="hover:underline font-semibold">Products</a>
            <a href="admin/manage_products.php" class="hover:underline">Admin Panel</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-10">

        <h2 class="text-3xl font-bold text-gray-800 mb-2">Our Products</h2>
        <p class="text-gray-500 mb-8">Browse our latest collection</p>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        <?php
        $result = mysqli_query($conn, "SELECT * FROM products WHERE stock_qty > 0 ORDER BY created_at DESC");

        if (mysqli_num_rows($result) === 0) {
            echo '<p class="col-span-4 text-center text-gray-500 py-12">No products available at the moment.</p>';
        }

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-200 overflow-hidden flex flex-col">
                <!-- Placeholder image -->
                <div class="bg-blue-100 h-44 flex items-center justify-center text-5xl">🛍️</div>

                <div class="p-4 flex flex-col flex-grow">
                    <span class="text-xs font-semibold text-blue-600 uppercase mb-1">
                        <?= htmlspecialchars($row['category']) ?>
                    </span>
                    <h3 class="text-base font-bold text-gray-800 mb-1 leading-tight">
                        <?= htmlspecialchars($row['name']) ?>
                    </h3>
                    <p class="text-gray-500 text-sm mb-3 flex-grow">
                        <?= htmlspecialchars($row['description']) ?>
                    </p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="text-blue-800 font-bold text-lg">
                            KES <?= number_format($row['price'], 2) ?>
                        </span>
                        <span class="text-xs text-gray-400">
                            Stock: <?= (int)$row['stock_qty'] ?>
                        </span>
                    </div>
                    <button class="mt-3 w-full bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold py-2 rounded-lg transition">
                        Add to Cart
                    </button>
                </div>
            </div>
        <?php } ?>

        </div>
    </div>

    <footer class="text-center text-gray-400 text-sm py-8">
        ShopMart &copy; <?= date('Y') ?> | BIT3208 CAT 2 | Stephen Otiende
    </footer>
</body>
</html>
