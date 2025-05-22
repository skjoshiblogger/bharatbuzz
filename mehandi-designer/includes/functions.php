<?php
// This file will contain general utility functions for the Mehandi Design Generator.
// It will require db_connect.php for database interactions, specifically the getPDOConnection() function.
// Example:
// require_once 'db_connect.php';
// $pdo = getPDOConnection();

/**
 * Fetches all festivals from the database, ordered by name.
 *
 * @param PDO $pdo The database connection object.
 * @return array An array of festival data (id, name, description, color_theme) or an empty array on failure/error.
 */
function get_all_festivals(PDO $pdo): array {
    try {
        $stmt = $pdo->query("SELECT id, name, description, color_theme FROM festivals ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // In a real application, log this error
        error_log("Error fetching festivals: " . $e->getMessage());
        return []; // Return an empty array on error
    }
}

/**
 * Fetches a single blog post from the database by its ID or slug, only if it's published.
 *
 * @param PDO $pdo The database connection object.
 * @param string|int $identifier The ID (integer) or slug (string) of the post.
 * @return array|false The blog post data as an associative array, or false if not found or error.
 */
function get_blog_post_by_id_or_slug(PDO $pdo, $identifier) {
    try {
        if (is_numeric($identifier)) {
            $sql = "SELECT id, title, slug, content, featured_image, category_id, status, views, created_at 
                    FROM blog_posts 
                    WHERE id = :identifier AND status = 'published'";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':identifier', $identifier, PDO::PARAM_INT);
        } else {
            $sql = "SELECT id, title, slug, content, featured_image, category_id, status, views, created_at 
                    FROM blog_posts 
                    WHERE slug = :identifier AND status = 'published'";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':identifier', $identifier, PDO::PARAM_STR);
        }
        $stmt->execute();
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        return $post ?: false; // Return the post or false if no rows found
    } catch (PDOException $e) {
        error_log("Error fetching single blog post: " . $e->getMessage());
        return false;
    }
}

/**
 * Fetches blog posts from the database.
 *
 * @param PDO $pdo The database connection object.
 * @param array $filters Optional array of filters (not implemented in this step).
 * @return array An array of blog post data or an empty array on failure/error.
 */
function get_blog_posts(PDO $pdo, array $filters = []): array {
    // Filter logic to be added in a future step. For now, $filters is unused.
    try {
        $sql = "SELECT id, title, slug, LEFT(content, 150) as excerpt, featured_image, category_id, created_at 
                FROM blog_posts 
                WHERE status = 'published' 
                ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching blog posts: " . $e->getMessage());
        return [];
    }
}

/**
 * Fetches gallery images from the database.
 *
 * @param PDO $pdo The database connection object.
 * @param array $filters Optional array of filters (not implemented in this step).
 * @return array An array of gallery image data or an empty array on failure/error.
 */
function get_gallery_images(PDO $pdo, array $filters = []): array {
    // Filter logic to be added in a future step. For now, $filters is unused.
    try {
        $sql = "SELECT id, title, image_path, festival_id, body_part_id, is_featured FROM gallery_images ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching gallery images: " . $e->getMessage());
        return [];
    }
}

/**
 * Fetches patterns from the database, optionally filtered by category.
 *
 * @param PDO $pdo The database connection object.
 * @param int|null $category_id The ID of the category to filter by. If null, fetches all patterns.
 * @return array An array of pattern data (id, name, file_path, category_id) or an empty array on failure/error.
 */
function get_patterns_by_category(PDO $pdo, ?int $category_id = null): array {
    try {
        if ($category_id !== null) {
            $sql = "SELECT id, name, file_path, category_id FROM patterns WHERE category_id = :category_id ORDER BY name ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        } else {
            $sql = "SELECT id, name, file_path, category_id FROM patterns ORDER BY name ASC";
            $stmt = $pdo->prepare($sql); // Prepare even for query without params for consistency
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching patterns: " . $e->getMessage());
        return [];
    }
}

/**
 * Fetches all body parts from the database, ordered by name.
 *
 * @param PDO $pdo The database connection object.
 * @return array An array of body part data (id, name, display_name, image_path) or an empty array on failure/error.
 */
function get_all_body_parts(PDO $pdo): array {
    try {
        $stmt = $pdo->query("SELECT id, name, display_name, image_path FROM body_parts ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // In a real application, log this error
        error_log("Error fetching body parts: " . $e->getMessage());
        return []; // Return an empty array on error
    }
}

// --- Sample Usage (for testing purposes, remove or comment out in production) ---
/*
require_once 'db_connect.php'; // Adjust path as necessary

$pdo = getPDOConnection();

if ($pdo) {
    echo "<h2>Festivals</h2>";
    $festivals = get_all_festivals($pdo);
    if ($festivals) {
        echo "<ul>";
        foreach ($festivals as $festival) {
            echo "<li>" . htmlspecialchars($festival['name']) . " - " . htmlspecialchars($festival['description']) . " (Theme: " . htmlspecialchars($festival['color_theme']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No festivals found or error fetching them.</p>";
    }

    echo "<h2>Body Parts</h2>";
    $body_parts = get_all_body_parts($pdo);
    if ($body_parts) {
        echo "<ul>";
        foreach ($body_parts as $part) {
            echo "<li>" . htmlspecialchars($part['display_name']) . " (Path: " . htmlspecialchars($part['image_path']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No body parts found or error fetching them.</p>";
    }
} else {
    echo "<p>Failed to connect to the database.</p>";

    // ... (previous sample usage for festivals, body_parts, patterns, gallery_images, all blog posts)

    echo "<h2>Single Blog Post (by slug 'history-of-mehandi')</h2>";
    $single_post_slug = get_blog_post_by_id_or_slug($pdo, 'history-of-mehandi');
    if ($single_post_slug) {
        echo "<h3>" . htmlspecialchars($single_post_slug['title']) . "</h3>";
        echo "<p>" . htmlspecialchars(substr($single_post_slug['content'], 0, 100)) . "...</p>";
    } else {
        echo "<p>Post with slug 'history-of-mehandi' not found or not published.</p>";
    }

    echo "<h2>Single Blog Post (by ID 1)</h2>";
    $single_post_id = get_blog_post_by_id_or_slug($pdo, 1);
    if ($single_post_id) {
        echo "<h3>" . htmlspecialchars($single_post_id['title']) . "</h3>";
        echo "<p>" . htmlspecialchars(substr($single_post_id['content'], 0, 100)) . "...</p>";
    } else {
        echo "<p>Post with ID 1 not found or not published.</p>";
    }
    
    echo "<h2>Blog Posts</h2>";
    $blog_posts = get_blog_posts($pdo);
    if ($blog_posts) {
        echo "<ul>";
        foreach ($blog_posts as $post) {
            echo "<li><a href=\"#\">" . htmlspecialchars($post['title']) . "</a> - " . htmlspecialchars($post['excerpt']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No blog posts found or error fetching them.</p>";
    }

    echo "<h2>Gallery Images</h2>";
    $gallery_items = get_gallery_images($pdo);
    if ($gallery_items) {
        echo "<ul>";
        foreach ($gallery_items as $item) {
            echo "<li>" . htmlspecialchars($item['title']) . " (Path: " . htmlspecialchars($item['image_path']) . ", Featured: " . $item['is_featured'] . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No gallery images found or error fetching them.</p>";
    }

    echo "<h2>Patterns (All)</h2>";
    $all_patterns = get_patterns_by_category($pdo);
    if ($all_patterns) {
        echo "<ul>";
        foreach ($all_patterns as $pattern) {
            echo "<li>" . htmlspecialchars($pattern['name']) . " (Category ID: " . htmlspecialchars($pattern['category_id']) . ", Path: " . htmlspecialchars($pattern['file_path']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No patterns found or error fetching them.</p>";
    }

    echo "<h2>Patterns (Category 1)</h2>";
    $category_1_patterns = get_patterns_by_category($pdo, 1);
    if ($category_1_patterns) {
        echo "<ul>";
        foreach ($category_1_patterns as $pattern) {
            echo "<li>" . htmlspecialchars($pattern['name']) . " (Path: " . htmlspecialchars($pattern['file_path']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No patterns found in category 1 or error fetching them.</p>";
    }
}
*/
?>
