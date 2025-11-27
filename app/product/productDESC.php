<?php
include '../header.php';
// Example: product id
$product_id = req('product_id');

$product = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$product->execute([$product_id]);
$product = $product->fetch();

// Load all images for this product
$stmt = $conn->prepare("SELECT file_name FROM product_images WHERE product_id = ?");
$stmt->execute([$product_id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no images found, show placeholder
if (empty($images)) {
    $images = [
        ['file_name' => 'no_image.png']
    ];
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Description</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/prodDESC.css">

</head>

<body>

    <div class="gallery-wrapper">
        <div class="IMG">
            <!-- MAIN IMAGE -->
            <div class="main-img-box">
                <span class="arrow left-arrow" onclick="prevImg()">❮</span>
                <img id="mainImage" src="prod/images/<?= $images[0]['file_name'] ?>">
                <span class="arrow right-arrow" onclick="nextImg()">❯</span>
            </div>

            <!-- THUMBNAILS -->
            <div class="thumbnail-list">
                <?php foreach ($images as $i => $img): ?>
                    <img src="prod/images/<?= $img['file_name'] ?>"
                        class="thumb <?= $i == 0 ? 'active' : '' ?>"
                        onclick="showImg(<?= $i ?>)">
                <?php endforeach; ?>
            </div>
        </div>
        <div class="product-info">
            <h2><?= htmlspecialchars($product['name']); ?></h2>
            <p><strong>Category:</strong> <?= htmlspecialchars($product['category']); ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($product['description']); ?></p>
            <p><strong>Price:</strong> RM <?= htmlspecialchars(number_format($product['price'], 2)); ?></p>
            <p><strong>Stock:</strong> <?= htmlspecialchars($product['stock']); ?></p>
            </div>

    </div>



    <script>
        let images = [
            <?php foreach ($images as $img): ?> "prod/images/<?= $img['file_name'] ?>",
            <?php endforeach; ?>
        ];

        let current = 0;

        function showImg(i) {
            current = i;
            document.getElementById("mainImage").src = images[i];
            updateActive();
        }

        function prevImg() {
            current = (current > 0) ? current - 1 : images.length - 1;
            document.getElementById("mainImage").src = images[current];
            updateActive();
        }

        function nextImg() {
            current = (current < images.length - 1) ? current + 1 : 0;
            document.getElementById("mainImage").src = images[current];
            updateActive();
        }

        function updateActive() {
            let thumbs = document.querySelectorAll(".thumb");
            thumbs.forEach(t => t.classList.remove("active"));
            thumbs[current].classList.add("active");
        }
    </script>

</body>

</html>