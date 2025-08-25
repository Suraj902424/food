<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'include/head.php'; ?>
</head>
<body>

<?php include 'include/topbar.php'; ?>
<?php include 'include/header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb-area bg-cover shadow dark text-center text-light" style="background-image: url(assets/img/shape/5.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1>Special Food</h1>
                <ul class="breadcrumb">
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li>Food</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Product Section -->
<div class="validtheme-shop-area default-padding">
    <div class="container">

        <!-- Half/Full Toggle Buttons -->
        <div class="row mb-4">
            <div class="col-lg-12 text-center">
                <ul class="meal-type list-inline">
                    <li class="list-inline-item btn btn-sm btn-outline-dark" onclick="setGlobalPrice('half')" style="cursor:pointer;">Half</li>
                    <li class="list-inline-item btn btn-sm btn-outline-dark" onclick="setGlobalPrice('full')" style="cursor:pointer;">Full</li>
                </ul>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row">
            <ul class="vt-products columns-4">
                <?php
                $limit = 8;
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $offset = ($page - 1) * $limit;

                $productQuery = "SELECT * FROM tbl_product WHERE status = 1 LIMIT $offset, $limit";
                $productResult = mysqli_query($conn, $productQuery);

                while ($product = mysqli_fetch_assoc($productResult)) {
                    $pid = $product['id'];
                    $image = !empty($product['image1']) ? 'admin/uploads/products/' . $product['image1'] : 'assets/img/food/default.jpg';
                    $name = htmlspecialchars($product['name']);
                    $desc = strip_tags($product['description']);
                    $price_half = htmlspecialchars($product['price_half']);
                    $price_full = htmlspecialchars($product['price_full']);
                ?>
                    <li class="product">
                        <div class="product-contents">
                            <div class="product-image">
                                <a href="#"><img src="<?= $image ?>" alt="<?= $name ?>"></a>
                                <div class="shop-action">
                                    <ul>
                                        <li class="wishlist"><a href="#"><span>Add to wishlist</span></a></li>
                                        <li class="quick-view"><a href="#"><span>Quick view</span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="product-caption">
                                <div class="product-tags">
                                    <a href="#">Food</a>
                                </div>
                                <h4 class="product-title"><a href="#"><?= $name ?></a></h4>
                                <div class="price" id="price_<?= $pid ?>" data-half="<?= $price_half ?>" data-full="<?= $price_full ?>">
                                    ₹<?= $price_half ?>
                                </div>
                                <p><?= $desc ?></p>
                                <a href="book" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                            </div>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <!-- Pagination -->
        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <ul class="pagination justify-content-center">
                    <?php
                    $totalQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_product WHERE status = 1");
                    $totalRow = mysqli_fetch_assoc($totalQuery);
                    $totalPages = ceil($totalRow['total'] / $limit);

                    if ($page > 1) {
                        echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . '">« Prev</a></li>';
                    }

                    for ($i = 1; $i <= $totalPages; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                    }

                    if ($page < $totalPages) {
                        echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . '">Next »</a></li>';
                    }
                    ?>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- JS for Half/Full Price Toggle -->
<script>
function setGlobalPrice(type) {
    const prices = document.querySelectorAll('[id^="price_"]');
    prices.forEach(priceEl => {
        const value = type === 'half' ? priceEl.dataset.half : priceEl.dataset.full;
        priceEl.innerText = '₹' + value;
    });
}
</script>






                                <!-- Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <span class="onsale">Sale!</span>
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/2.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">Creamy</a>
                                                <a href="#">Burger</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Beef Burger</a>
                                            </h4>
                                            <div class="price">
                                                <span><del>$8.00</del></span>
                                                <span>$5.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li>
                             Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/3.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">Beef</a>
                                                <a href="#">Steak</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Grilled Flank Steak</a>
                                            </h4>
                                            <div class="price">
                                                <span>$14.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li>
                      Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/5.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">BBQ</a>
                                                <a href="#">Meat</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Barbecue Chicken</a>
                                            </h4>
                                            <div class="price">
                                                <span>$8.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/8.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">Food</a>
                                                <a href="#">Roll</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Vegetable Roll</a>
                                            </h4>
                                            <div class="price">
                                                <span>$25.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/6.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">Pasta</a>
                                                <a href="#">Spicy</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Creamy Pasta</a>
                                            </h4>
                                            <div class="price">
                                                <span><del>$18.00</del></span>
                                                <span>$13.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/7.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">Meat</a>
                                                <a href="#">Shawarma</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Chicken Shawarma</a>
                                            </h4>
                                            <div class="price">
                                                <span>$3.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/shop/4.png" alt="Product">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="wishlist">
                                                        <a href="#"><span>Add to wishlist</span></a>
                                                    </li>
                                                    <li class="quick-view">
                                                        <a href="#"><span>Quick view</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">Sandwich</a>
                                                <a href="#">Chicken</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">Submarine Sandwich</a>
                                            </h4>
                                            <div class="price">
                                                <span>$6.00</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                            <!-- </ul>
                        </div> -->
                        <!-- End Product Grid Vies -->

                        <!-- Start Product List Vies -->
                        <!-- <div class="tab-pane fade" id="list-tab" role="tabpanel" aria-labelledby="list-tab-control">
                           <ul class="vt-products colums-2">  -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="row align-center">
                                            <div class="col-lg-5 col-md-5">
                                                <div class="product-image">
                                                    <a href="shop-single.html">
                                                        <img src="assets/img/shop/6.png" alt="Product">
                                                    </a>
                                                    <div class="shop-action">
                                                        <ul>
                                                            <li class="cart">
                                                                <a href="#"><span>Add to cart</span></a>
                                                            </li>
                                                            <li class="wishlist">
                                                                <a href="#"><span>Add to wishlist</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7 col-md-7">
                                                <div class="product-caption">
                                                    <div class="product-tags">
                                                        <a href="#">Pasta</a>
                                                        <a href="#">Spicy</a>
                                                    </div>
                                                    <h4 class="product-title">
                                                        <a href="shop-single.html">Creamy Pasta</a>
                                                    </h4>
                                                    <div class="price">
                                                        <span>$26.00</span>
                                                    </div>
                                                    <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                                <!-- Single product -->
                                <!-- <li class="product">
                                    <div class="product-contents">
                                        <div class="row align-center">
                                            <div class="col-lg-5 col-md-5">
                                                <div class="product-image">
                                                    <a href="shop-single.html">
                                                        <img src="assets/img/shop/1.png" alt="Product">
                                                    </a>
                                                    <div class="shop-action">
                                                        <ul>
                                                            <li class="cart">
                                                                <a href="#"><span>Add to cart</span></a>
                                                            </li>
                                                            <li class="wishlist">
                                                                <a href="#"><span>Add to wishlist</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7 col-md-7">
                                                <div class="product-caption">
                                                    <div class="product-tags">
                                                        <a href="#">Cheese</a>
                                                        <a href="#">Pizza</a>
                                                    </div>
                                                    <h4 class="product-title">
                                                        <a href="shop-single.html">Margherita Pizza</a>
                                                    </h4>
                                                    <div class="price">
                                                        <span><del>$28.00</del></span>
                                                        <span>$17.00</span>
                                                    </div>
                                                    <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> Add to cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Single product -->

                            <!-- </ul>
                        </div> -->
                        <!-- End Product List Vies -->


                    <!-- </div> -->
                    <!-- End Tab Content  -->

                    

                    <!-- Pgination -->
                    <!-- <nav class="woocommerce-pagination">
                        <ul class="page-numbers">
                            <li><a class="previous page-numbers" href="#"><i class="fas fa-angle-left"></i></a></li>

                            <li><span aria-current="page" class="page-numbers current">1</span></li>
                            <li><a class="page-numbers" href="#">2</a></li>
                            <li><a class="next page-numbers" href="#"><i class="fas fa-angle-right"></i></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div> -->

       <?php include 'include/footer.php' ?> 
    

    <?php include 'include/js.php' ?>
</body>

</html> 