<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'include/head.php'; ?>
    <style>
      /* Additional style for steps */
      .step { display: none; }
      .step.active { display: block; }
      .btn-group { margin-top: 20px; }
    </style>
</head>
<body>

<?php include 'include/topbar.php'; ?>
<?php include 'include/header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb-area bg-cover shadow dark text-center text-light" style="background-image: url(assets/img/shape/5.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1>Restaurant Best Food</h1>
                <ul class="breadcrumb">
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li>Menu</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="contact-form-area default-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="form-box shadow-lg p-5 rounded bg-white">
          <div class="heading text-center mb-4">
            <h5 class="text-muted">BOOK YOUR TABLE</h5>
            <h2 class="fw-bold">Book Your Order</h2>
          </div>

          <form action="submit_booking.php" method="POST" id="bookingForm">

            <!-- Step 1: Order Details -->
            <div class="step active" id="step1">
              <div class="row g-4">

                <!-- Name -->
                <div class="col-md-6">
                  <input type="text" name="customer_name" class="form-control" placeholder="Your Name *" required>
                </div>

                <!-- Mobile -->
                <div class="col-md-6">
                  <input type="tel" name="mobile" class="form-control" placeholder="Mobile Number *" pattern="[0-9]{10}" required>
                </div>

                <!-- Email -->
                <div class="col-md-12">
                  <input type="email" name="email" class="form-control" placeholder="Email Address *" required>
                </div>

                <!-- Table -->
                <div class="col-md-6">
                  <select name="table_number" class="form-select" required>
                    <option value="">Select Table</option>
                    <?php for ($i = 1; $i <= 40; $i++) { ?>
                      <option value="<?= $i ?>">Table <?= $i ?></option>
                    <?php } ?>
                  </select>
                </div>

                <!-- Category -->
                <div class="col-md-6">
                  <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    <?php
                    include 'config.php';
                    $cat_res = mysqli_query($conn, "SELECT * FROM tbl_product_category WHERE status=1");
                    while ($cat = mysqli_fetch_assoc($cat_res)) {
                      echo '<option value="'.$cat['id'].'">'.$cat['name'].'</option>';
                    }
                    ?>
                  </select>
                </div>

                <!-- Product -->
                <div class="col-md-12">
                  <select name="product_id" id="product_id" class="form-select" required disabled>
                    <option value="">Select Product</option>
                  </select>
                </div>

                <!-- Size -->
                <div class="col-md-12 radio-group">
                  <input type="radio" id="half" name="size" value="half" checked>
                  <label for="half">Half</label>

                  <input type="radio" id="full" name="size" value="full">
                  <label for="full">Full</label>
                </div>

                <!-- Quantity -->
                <div class="col-md-6">
                  <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" required placeholder="Quantity">
                </div>

                <!-- Total Price -->
                <div class="col-md-6">
                  <input type="text" name="total_price" id="total_price" class="form-control" readonly placeholder="Total Price">
                </div>

              </div>

              <div class="btn-group text-center">
                <button type="button" id="nextBtn" class="btn btn-dark w-100 py-2 fw-bold">Next: Review & Checkout</button>
              </div>
            </div>

            <!-- Step 2: Checkout Review -->
            <div class="step" id="step2">
              <h4 class="mb-4 text-center">Review Your Order</h4>
              <div id="orderSummary" class="mb-4" style="font-size:16px; line-height:1.6;">
                <!-- Summary content will be injected here by JS -->
              </div>

              <div class="btn-group d-flex gap-3">
                <button type="button" id="prevBtn" class="btn btn-secondary flex-grow-1">Back</button>
                <button type="submit" class="btn btn-success flex-grow-1">Confirm & Book Now</button>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'include/footer.php'; ?>
<?php include 'include/js.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const categorySelect = document.getElementById('category_id');
  const productSelect = document.getElementById('product_id');
  const quantityInput = document.getElementById('quantity');
  const totalPriceInput = document.getElementById('total_price');
  const sizeRadios = document.querySelectorAll('input[name="size"]');

  // Steps
  const step1 = document.getElementById('step1');
  const step2 = document.getElementById('step2');
  const nextBtn = document.getElementById('nextBtn');
  const prevBtn = document.getElementById('prevBtn');
  const orderSummary = document.getElementById('orderSummary');

  // Load products on category change
  categorySelect.addEventListener('change', function () {
    const catId = this.value;
    productSelect.disabled = true;
    productSelect.innerHTML = '<option>Loading...</option>';

    fetch('get_products.php?cat_id=' + catId)
      .then(res => res.json())
      .then(data => {
        let html = '<option value="">Select Product</option>';
        data.forEach(product => {
          html += `<option value="${product.id}" data-half="${product.price_half}" data-full="${product.price_full}">${product.name}</option>`;
        });
        productSelect.innerHTML = html;
        productSelect.disabled = false;
        updateTotal();
      });
  });

  // Calculate total price
  function updateTotal() {
    const selectedProduct = productSelect.options[productSelect.selectedIndex];
    const size = document.querySelector('input[name="size"]:checked').value;
    const qty = parseInt(quantityInput.value) || 1;

    if (!selectedProduct || !selectedProduct.dataset[size]) {
      totalPriceInput.value = '';
      return;
    }

    const price = parseFloat(selectedProduct.dataset[size]);
    if (isNaN(price)) {
      totalPriceInput.value = '';
      return;
    }

    const total = price * qty;
    totalPriceInput.value = '₹' + total.toFixed(2);
  }

  productSelect.addEventListener('change', updateTotal);
  sizeRadios.forEach(radio => radio.addEventListener('change', updateTotal));
  quantityInput.addEventListener('input', updateTotal);

  // Show summary for checkout step
  function showSummary() {
    const name = document.querySelector('input[name="customer_name"]').value;
    const mobile = document.querySelector('input[name="mobile"]').value;
    const email = document.querySelector('input[name="email"]').value;
    const table = document.querySelector('select[name="table_number"]').value;
    const categoryText = categorySelect.options[categorySelect.selectedIndex].text;
    const productText = productSelect.options[productSelect.selectedIndex]?.text || '';
    const size = document.querySelector('input[name="size"]:checked').value;
    const quantity = quantityInput.value;
    const total = totalPriceInput.value;

    let summaryHtml = `
      <p><strong>Name:</strong> ${name}</p>
      <p><strong>Mobile:</strong> ${mobile}</p>
      <p><strong>Email:</strong> ${email}</p>
      <p><strong>Table Number:</strong> ${table}</p>
      <p><strong>Category:</strong> ${categoryText}</p>
      <p><strong>Product:</strong> ${productText}</p>
      <p><strong>Size:</strong> ${size.charAt(0).toUpperCase() + size.slice(1)}</p>
      <p><strong>Quantity:</strong> ${quantity}</p>
      <p><strong>Total Price:</strong> ${total}</p>
    `;
    orderSummary.innerHTML = summaryHtml;
  }

  // Navigation between steps
  nextBtn.addEventListener('click', function() {
    // Basic validation: ensure product selected & total price
    if (!productSelect.value) {
      alert('Please select a product.');
      return;
    }
    if (!totalPriceInput.value) {
      alert('Total price cannot be empty.');
      return;
    }

    // Show summary & move to step 2
    showSummary();
    step1.classList.remove('active');
    step2.classList.add('active');
    window.scrollTo({top:0, behavior: 'smooth'});
  });

  prevBtn.addEventListener('click', function() {
    step2.classList.remove('active');
    step1.classList.add('active');
  });

});
</script>

<style>
  .contact-form-area {
  padding: 60px 0;
  background: #f8f9fa;
}
.form-box {
  background: #fff;
  border-radius: 12px;
}
.form-control, .form-select {
  height: 48px;
  border-radius: 8px;
  font-size: 15px;
}
.form-control:focus, .form-select:focus {
  border-color: #c59d5f;
  box-shadow: none;
}
.btn-dark {
  background-color: #c59d5f;
  border: none;
}
.btn-dark:hover {
  background-color: #a27d3b;
}
.radio-group {
  display: flex;
  gap: 20px;
  margin: 10px 0;
}

.radio-group input[type="radio"] {
  display: none;
}

.radio-group label {
  padding: 10px 25px;
  border: 2px solid #ccc;
  border-radius: 30px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 500;
  background-color: #fff;
  color: #333;
}

.radio-group input[type="radio"]:checked + label {
  background-color: #005eff;
  color: #fff;
  border-color: #005eff;
  box-shadow: 0 0 8px rgba(0, 94, 255, 0.4);
}
</style>

</body>
</html>
