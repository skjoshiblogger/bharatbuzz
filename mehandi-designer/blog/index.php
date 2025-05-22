<?php
// Include necessary files (adjust path as this file is in a subdirectory)
require_once __DIR__ . '/../../includes/db_connect.php';
require_once __DIR__ . '/../../includes/functions.php';

// Get PDO connection
$pdo = getPDOConnection();

// Fetch blog posts
$blog_posts = [];
if ($pdo) {
    $blog_posts = get_blog_posts($pdo);
} else {
    // Handle database connection error, perhaps log it or display a message
    error_log("Failed to connect to the database for blog/index.php.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Mehandi Blog</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Basic styling for the blog posts grid */
        .blog-posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* Responsive grid */
            gap: 20px;
            padding: 20px;
        }
        .blog-post-item {
            border: 1px solid #ddd;
            padding: 15px;
            background-color: #fff;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }
        .blog-post-item img {
            max-width: 100%;
            height: auto;
            display: block;
            margin-bottom: 10px;
        }
        .blog-post-item h2 {
            font-size: 1.5em;
            margin-top: 0;
        }
        .blog-post-item h2 a {
            text-decoration: none;
            color: #333;
        }
        .blog-post-item h2 a:hover {
            color: #555;
        }
        .post-excerpt {
            font-size: 0.9em;
            color: #666;
            line-height: 1.6;
        }
        .blog-post-item a.read-more {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .blog-post-item a.read-more:hover {
            text-decoration: underline;
        }
        .post-meta {
            font-size: 0.8em;
            color: #777;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <header>
        <!-- Adjusting paths for navigation from blog/index.php -->
        <h1>Mehandi Designs</h1>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="../generator.php">Generator</a></li>
                <li><a href="../gallery.php">Gallery</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="../admin/">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Our Mehandi Blog</h1>

        <section id="blog-filters">
            <!-- Blog filters and search will go here -->
            <p style="text-align:center; padding: 10px; background-color: #f0f0f0; margin-bottom:20px;">Blog filters and search options will go here.</p>
        </section>

        <section class="blog-posts-grid">
            <?php if (!empty($blog_posts)): ?>
                <?php foreach ($blog_posts as $post): ?>
                    <article class="blog-post-item">
                        <?php if (!empty($post['featured_image'])): ?>
                            <!-- Assuming image paths like 'blog/image.png' are relative to a common image directory e.g., 'assets/images/' -->
                            <!-- For now, using the path as stored, assuming it's relative to project root or a known base. -->
                            <!-- To make it work, images should be in 'mehandi-designer/assets/images/blog/filename.png' or similar -->
                            <img src="<?php echo htmlspecialchars('../../assets/images/' . $post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                        <?php endif; ?>
                        <h2><a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
                        <p class="post-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?>...</p>
                        <a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" class="read-more">Read More</a>
                        <p class="post-meta">Posted on <?php echo date("F j, Y", strtotime($post['created_at'])); ?></p>
                        <!-- Future: Display category name by fetching it based on $post['category_id'] -->
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No blog posts found. Please check back later.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Mehandi Design Generator</p>
        <ul>
            <!-- Adjusting paths for footer links from blog/index.php -->
            <li><a href="#">Privacy Policy</a></li> <!-- (Path might need ../ if linking to a root page) -->
            <li><a href="#">Contact Us</a></li>   <!-- (Path might need ../ if linking to a root page) -->
        </ul>
    </footer>
</body>
</html>
