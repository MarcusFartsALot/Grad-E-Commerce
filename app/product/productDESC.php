<?php
include '../header.php';
// Example: product id
$product_id = req('product_id');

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
    <style>
        .gallery-wrapper {
            width: 420px;
            margin: 20px auto;
            text-align: center;
            position: relative;
        }

        .main-img-box {
            width: 400px;
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            position: relative;
        }

        .main-img-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #fff;
        }

        /* arrows */
        /* arrows */
        .arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 32px;
            color: #333;
            background: rgb(255 255 255 / 42%);
            padding: 6px 10px;
            cursor: pointer;
            z-index: 10;
            user-select: none;

            /* Smooth transition for transform, background, and shadow */
            transition: transform 0.3s ease;
        }

        .left-arrow {
            left: 0px;
        }

        .right-arrow {
            right: 0px;
        }

        .arrow:hover {
            transform: translateY(-50%) scale(1.15);
        }



        /* move inside the box */


        /* thumbnails */
        .thumbnail-list {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .thumbnail-list img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border: 2px solid transparent;
            border-radius: 6px;
            cursor: pointer;
        }

        .thumbnail-list img.active {
            border-color: orange;
        }
    </style>
</head>

<body>

    <div class="gallery-wrapper">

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