<?php
include_once '../_base.php';

auth("customer", "admin");

if (is_post() && isset($_POST['place_order'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $address = $_POST['flat'] . ", " . $_POST['street'] . ", " . $_POST['city'];
    $address = filter_var($address, FILTER_SANITIZE_STRING);
    $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);

    if (!isset($_SESSION['user_id'])) {
        temp('error', 'You must be logged in to place an order!');
        return;
    } else {

        $user_id = $_SESSION['user_id'];

        // Check user's cart
        $verify_cart = $conn->prepare("SELECT * FROM carts WHERE user_id = ?");
        $verify_cart->execute([$user_id]);

        if ($verify_cart->rowCount() > 0) {
            $cart = $verify_cart->fetch(PDO::FETCH_ASSOC);
            $cart_id = $cart['cart_id'];

            $verify_items = $conn->prepare("SELECT * FROM cart_items WHERE cart_id = ?");
            $verify_items->execute([$cart_id]);

            if ($verify_items->rowCount() > 0) {
                $cart_items = $verify_items->fetchAll(PDO::FETCH_ASSOC);
                $total = 0;

                $insert_order = $conn->prepare("
                    INSERT INTO orders (user_id, address, total_amount, status) 
                    VALUES (?, ?, 0, 'pending')
                ");

                $insert_order->execute([
                    $user_id,
                    $address
                ]);

                $order_id = $conn->lastInsertId();


                // Insert items
                $insert_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)");

                foreach ($cart_items as $item) {
                    $get_price = $conn->prepare("SELECT price FROM products WHERE product_id = ?");
                    $get_price->execute([$item['product_id']]);
                    $price = $get_price->fetchColumn();

                    $subtotal = $price * $item['quantity'];
                    $total += $subtotal;

                    $insert_item->execute([$order_id, $item['product_id'], $item['quantity'], $subtotal]);
                }

                // Update order total
                $update_order = $conn->prepare("UPDATE orders SET total_amount = ? WHERE order_id = ?");
                $update_order->execute([$total, $order_id]);

                // Empty the cart
                $delete_cart_items = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
                $delete_cart_items->execute([$cart_id]);

                // --- Log action into user_actions ---              
                log_user_action($conn, $user_id, "Place Order", "User placed an order");


                redirect(BASE_URL . "order/orders.php");
                exit;
            } else {
                temp('error', 'Your cart is empty!');
            }
        } else {
            temp('error', 'No active cart found!');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/checkout.css">

</head>

<body>
    <?php include '../header.php'; ?>
    <section class="checkout">
        <h1 class="heading">checkout summary</h1>

        <?php if (isset($_GET['order_success'])): ?>
            <div class="success-message">
                Order placed successfully! <a href="products.php">Continue Shopping</a>
            </div>
        <?php endif; ?>

        <div class="checkout-steps">
            <div class="step active" data-step="shipping">
                <div class="circle">1</div>
                <span>SHIPPING</span>
            </div>
            <div class="step" data-step="payment">
                <div class="circle">2</div>
                <span>PAYMENT</span>
            </div>
            <div class="step" data-step="review">
                <div class="circle">3</div>
                <span>REVIEW</span>
            </div>
        </div>

        <div class="row">
            <form action="" method="POST" id="checkoutForm">
                <div class="form-section active" id="shipping-section">
                    <h3>Shipping Details</h3>
                    <div class="flex">
                        <div class="box">
                            <p>Your Name</p>
                            <?php html_text('name', "class='input' required maxlength='50' placeholder='Enter your name'", $name ?? ''); ?>
                            <p>Your Phone</p>
                            <input type="tel" name="number" required maxlength="15" placeholder="Enter your phone"
                                class="input">
                            <p>Your Email</p>
                            <input type="email" name="email" required maxlength="50" placeholder="Enter your email"
                                class="input">
                        </div>
                        <div class="box">
                            <p>Address Line 1</p>
                            <input type="text" name="flat" required maxlength="50" placeholder="Flat/Building number"
                                class="input">
                            <p>Address Line 2</p>
                            <input type="text" name="street" required maxlength="50" placeholder="Street/Locality"
                                class="input">
                            <p>City</p>
                            <input type="text" name="city" required maxlength="50" placeholder="Enter your city"
                                class="input">
                        </div>
                    </div>
                    <button type="button" class="btn next-btn" data-next="payment">Continue to Payment</button>
                </div>

                <div class="form-section" id="payment-section">
                    <h3>Payment Details</h3>
                    <div class="flex">
                        <div class="box1">
                            <p>Payment Method</p>
                            <select name="method" class="input" required>
                                <option value="cash on delivery">Cash on Delivery</option>
                                <option value="credit card">Credit Card</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                        <div class="box">
                            <p>Country</p>
                            <input type="text" name="country" required maxlength="50" placeholder="Enter your country"
                                class="input">
                            <p>Postal Code</p>
                            <input type="text" name="pin_code" required maxlength="10" placeholder="Enter postal code"
                                class="input">
                            <p>Address Type</p>
                            <select name="address_type" class="input" required>
                                <option value="home">Home</option>
                                <option value="office">Office</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex-btn">
                        <button type="button" class="btn prev-btn" data-prev="shipping">Back</button>
                        <button type="button" class="btn next-btn" data-next="review">Continue to Review</button>
                    </div>
                </div>

                <div class="form-section" id="review-section">
                    <h3>Review Your Order</h3>
                    <div class="review-summary">
                        <div class="review-item">
                            <h4>Shipping Information</h4>
                            <div id="shipping-review"></div>
                        </div>
                        <div class="review-item">
                            <h4>Payment Method</h4>
                            <div id="payment-review"></div>
                        </div>
                    </div>
                    <div class="flex-btn">
                        <button type="button" class="btn prev-btn" data-prev="payment">Back</button>
                        <button type="submit" class="btn place-order-btn" name="place_order">Place Order</button>
                    </div>
                </div>
            </form>

            <div class="summary">
                <h3 class="title">Your Order</h3>
                <?php
                $grand_total = 0;

                $verify_cart = $conn->prepare("SELECT * FROM carts WHERE user_id = ?");
                $verify_cart->execute([$user_id]);

                if ($verify_cart->rowCount() > 0) {
                    $cart = $verify_cart->fetch(PDO::FETCH_ASSOC);
                    $cart_id = $cart['cart_id'];

                    $verify_items = $conn->prepare("
                    SELECT ci.*, p.name, p.price, p.product_image 
                    FROM cart_items ci 
                    JOIN products p ON ci.product_id = p.product_id
                    WHERE ci.cart_id = ?
                ");
                    $verify_items->execute([$cart_id]);

                    if ($verify_items->rowCount() > 0) {
                        while ($item = $verify_items->fetch(PDO::FETCH_ASSOC)) {
                            $subtotal = $item['price'] * $item['quantity'];
                            $grand_total += $subtotal;
                            ?>
                            <div class="flex">
                                <img src="<?= BASE_URL ?>images/products/<?= $item['product_image']; ?>" class="image" alt="">
                                <div>
                                    <h3 class="name"><?= $item['name']; ?></h3>
                                    <p class="price">$<?= number_format($item['price'], 2); ?> x <?= $item['quantity']; ?></p>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p class="empty">Your cart is empty</p>';
                    }
                } else {
                    echo '<p class="empty">No active cart found</p>';
                }
                ?>
                <div class="grand-total">
                    <span>Total:</span>
                    <p>$<?= number_format($grand_total, 2); ?></p>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('checkoutForm');
            const steps = document.querySelectorAll('.step');
            const formSections = document.querySelectorAll('.form-section');
            const placeOrderBtn = document.querySelector('.place-order-btn');

            // Initialize form state
            let currentStep = 'shipping';

            // Navigation functions
            function goToStep(step) {
                // Validate current step before proceeding
                if (step !== 'shipping' && !validateStep(currentStep)) return;

                // Update UI
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.remove('active');
                document.querySelector(`#${currentStep}-section`).classList.remove('active');

                currentStep = step;

                document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('active');
                document.querySelector(`#${currentStep}-section`).classList.add('active');

                // Update review section if going to review
                if (step === 'review') {
                    updateReviewSection();
                }
            }

            // Step validation
            function validateStep(step) {
                let isValid = true;
                const section = document.querySelector(`#${step}-section`);
                const inputs = section.querySelectorAll('input[required], select[required]');

                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        input.classList.add('input-error');
                        isValid = false;
                    } else {
                        input.classList.remove('input-error');
                    }
                });

                if (!isValid) {
                    swal("Validation Error", "Please fill all required fields", "error");
                }

                return isValid;
            }

            // Update review section
            function updateReviewSection() {
                const formData = new FormData(form);
                const shippingReview = document.getElementById('shipping-review');
                const paymentReview = document.getElementById('payment-review');

                shippingReview.innerHTML = `
         <p class="shippingReview"><strong>Name :</strong> ${formData.get('name')}</p>
         <p class="shippingReview"><strong>Email :</strong> ${formData.get('email')}</p>
         <p class="shippingReview"><strong>Phone :</strong> ${formData.get('number')}</p>
         <p class="shippingReview"><strong>Address :</strong> ${formData.get('flat')}, ${formData.get('street')}, ${formData.get('city')}</p>
         <p class="shippingReview"><strong>Country :</strong> ${formData.get('country')}, ${formData.get('pin_code')}</p>
      `;

                paymentReview.innerHTML = `
         <p class="shippingReview"><strong>Method :</strong> ${formData.get('method')}</p>
         <p class="shippingReview"><strong>Address Type :</strong> ${formData.get('address_type')}</p>
      `;
            }

            // Navigation event listeners
            document.querySelectorAll('.next-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const nextStep = this.getAttribute('data-next');
                    goToStep(nextStep);
                });
            });

            document.querySelectorAll('.prev-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const prevStep = this.getAttribute('data-prev');
                    goToStep(prevStep);
                });
            });

            // Step click navigation
            steps.forEach(step => {
                step.addEventListener('click', function () {
                    const targetStep = this.getAttribute('data-step');
                    if (targetStep !== currentStep) {
                        goToStep(targetStep);
                    }
                });
            });

            placeOrderBtn.addEventListener('click', function () {
                let allValid = true;
                formSections.forEach(section => {
                    const inputs = section.querySelectorAll('input[required], select[required]');
                    inputs.forEach(input => {
                        if (!input.value.trim()) {
                            input.classList.add('input-error');
                            allValid = false;
                        }
                    });
                });

                if (!allValid) {
                    swal("Validation Error", "Please complete all form sections", "error");
                    const firstError = document.querySelector('.input-error');
                    if (firstError) {
                        const errorSection = firstError.closest('.form-section');
                        if (errorSection) {
                            const step = errorSection.id.replace('-section', '');
                            goToStep(step);
                        }
                    }
                    return;
                }

                if (allValid) {
                    const submitBtn = document.createElement('button');
                    submitBtn.type = 'submit';
                    submitBtn.name = 'place_order';
                    submitBtn.style.display = 'none';
                    form.appendChild(submitBtn);
                    submitBtn.click();
                    form.removeChild(submitBtn);
                }
            });

        });
    </script>
</body>

</html>