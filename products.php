<?php
$category = is_string($_GET['category'] ?? null) ? strtolower(str_replace('_', '-', trim($_GET['category']))) : '';
$allProducts = in_array($category, ['', 'products', 'all', 'all-products'], true);
include __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="product-grid-wrap">
        <h1 class="text-center" id="categoryPageTitle"><?= $allProducts ? 'All Products' : 'Our Products' ?></h1>
        <?php if ($allProducts): ?>
            <nav class="d-flex flex-wrap justify-content-center gap-2 my-4" aria-label="Shop by skin concern">
                <a class="btn btn-outline-dark rounded-pill" href="skin_care.php#sunscreen">Sunscreen</a>
                <a class="btn btn-outline-dark rounded-pill" href="skin_care.php#brightening">Brightening</a>
                <a class="btn btn-outline-dark rounded-pill" href="skin_care.php#acne">Acne</a>
                <a class="btn btn-outline-dark rounded-pill" href="skin_care.php#hyper-pigmentation">Hyper pigmentation</a>
                <a class="btn btn-outline-dark rounded-pill" href="skin_care.php#anti-ageing">Anti-Aging</a>
                <a class="btn btn-outline-dark rounded-pill" href="skin_care.php#dehydration">Dehydration</a>
            </nav>
        <?php endif; ?>
        <div class="product-count" id="productCount">Loading products...</div>

        <div class="products-grid" id="productsGrid"<?= $allProducts ? ' data-all-products' : '' ?>>
            <div class="text-center w-100 py-4">
                <div class="spinner-border text-dark"></div>
                <p class="mt-2">Loading products...</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
