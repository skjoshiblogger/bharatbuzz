<?php
// Include necessary files (adjust path as this file is in a subdirectory)
require_once __DIR__ . '/../../includes/db_connect.php';
require_once __DIR__ . '/../../includes/functions.php';

// Get PDO connection
$pdo = getPDOConnection();

// Retrieve the post identifier
$post_identifier = null;
if (isset($_GET['slug'])) {
    $post_identifier = $_GET['slug'];
} elseif (isset($_GET['id'])) {
    $post_identifier = $_GET['id'];
}

$post = null;
if ($pdo && $post_identifier) {
    $post = get_blog_post_by_id_or_slug($pdo, $post_identifier);
} elseif (!$pdo) {
    error_log("Failed to connect to the database for blog/post.php.");
}

// Determine page title
$page_title = "Blog Post"; // Default
if ($post) {
    $page_title = htmlspecialchars($post['title']);
} elseif ($post_identifier) {
    $page_title = "Post Not Found";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Mehandi Designs</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .single-blog-post {
            padding: 20px;
            background-color: #fff;
            margin: 20px auto; /* Center on page */
            max-width: 800px; /* Readable width */
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .single-blog-post .featured-image {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
        .single-blog-post h1 {
            font-size: 2.5em;
            margin-bottom: 0.5em;
        }
        .post-meta {
            font-size: 0.9em;
            color: #777;
            margin-bottom: 20px;
        }
        .post-content {
            line-height: 1.8;
            font-size: 1.1em;
        }
        .post-content p {
            margin-bottom: 1em;
        }
        .post-actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .post-actions h3 {
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <header>
        <!-- Adjusting paths for navigation from blog/post.php -->
        <h1>Mehandi Designs</h1>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="../generator.php">Generator</a></li>
                <li><a href="../gallery.php">Gallery</a></li>
                <li><a href="index.php">Blog</a></li>
                <li><a href="../admin/">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <article class="single-blog-post">
            <?php if (!$post_identifier): ?>
                <h1>No Post Specified</h1>
                <p>Please return to the <a href="index.php">blog index</a> and select a post.</p>
            <?php elseif ($pdo && $post): ?>
                <h1><?php echo htmlspecialchars($post['title']); ?></h1>
                
                <div class="post-meta">
                    Posted on <?php echo date("F j, Y", strtotime($post['created_at'])); ?>
                    <?php
                    // Future: Fetch and display category name
                    // if ($post['category_id']) {
                    //     // $category = get_category_by_id($pdo, $post['category_id']);
                    //     // if ($category) echo " in <a href='category.php?id=" . $category['id'] . "'>" . htmlspecialchars($category['name']) . "</a>";
                    // }
                    ?>
                </div>

                <?php if (!empty($post['featured_image'])): ?>
                    <img src="<?php echo htmlspecialchars('../../assets/images/' . $post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="featured-image">
                <?php endif; ?>

                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); // Using nl2br for newlines. Consider Markdown for rich content. ?>
                </div>

                <div class="post-actions">
                    <h3>Share this post:</h3>
                    <p><em>Social sharing links placeholder</em></p>
                    
                    <h3>Related Posts:</h3>
                    <p><em>Related posts placeholder</em></p>
                </div>

            <?php elseif (!$pdo): ?>
                 <h1>Error</h1>
                <p>Sorry, there was an issue connecting to the database. Please try again later.</p>
                <p><a href="index.php">Return to blog index</a>.</p>
            <?php else: // Post not found ?>
                <h1>Post Not Found</h1>
                <p>Sorry, the requested post (<code><?php echo htmlspecialchars($post_identifier); ?></code>) was not found or is not published. Please check the URL or return to the <a href="index.php">blog index</a>.</p>
            <?php endif; ?>
        </article>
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
