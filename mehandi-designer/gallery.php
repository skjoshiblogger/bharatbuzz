<?php
// Include necessary files
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Get PDO connection
$pdo = getPDOConnection();

// Fetch gallery images
$gallery_images = [];
if ($pdo) {
    $gallery_images = get_gallery_images($pdo);
} else {
    // Handle database connection error, perhaps log it or display a message
    error_log("Failed to connect to the database for gallery.php.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mehandi Designs Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Basic styling for the gallery grid */
        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px; /* Space between items */
            padding: 20px;
            justify-content: center; /* Center items if they don't fill the row */
        }
        .gallery-item {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            background-color: #fff;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
            width: 250px; /* Fixed width for items */
        }
        .gallery-item img {
            max-width: 100%;
            height: auto;
            display: block;
            margin-bottom: 10px;
            max-height: 200px; /* Limit image height to keep items uniform */
            object-fit: cover; /* Ensure images cover the area without distortion */
        }
        .gallery-item h3 {
            font-size: 1.1em;
            margin: 0.5em 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Mehandi Designs</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="generator.php">Generator</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="blog/">Blog</a></li>
                <li><a href="admin/">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Mehandi Designs Gallery</h1>

        <section id="gallery-filters">
            <!-- Filter options will go here -->
            <p style="text-align:center; padding: 10px; background-color: #f0f0f0; margin-bottom:20px;">Filter options will go here.</p>
        </section>

        <section class="gallery-grid">
            <?php if (!empty($gallery_images)): ?>
                <?php foreach ($gallery_images as $image): ?>
                    <div class="gallery-item">
                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="<?php echo htmlspecialchars($image['title']); ?>">
                        <h3><?php echo htmlspecialchars($image['title']); ?></h3>
                        <?php if ($image['is_featured']): ?>
                            <p><strong>Featured!</strong></p>
                        <?php endif; ?>
                        <!-- You could add more details like festival or body part if you fetch those names -->
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No gallery images found. Please check back later or try different filters.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Mehandi Design Generator</p>
        <ul>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Contact Us</a></li>
        </ul>
    </footer>
</body>
</html>
