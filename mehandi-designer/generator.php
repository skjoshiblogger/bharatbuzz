<?php
// Include necessary files
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Get PDO connection
$pdo = getPDOConnection();

// Fetch data for dropdowns
$festivals = [];
$body_parts = [];

if ($pdo) {
    $festivals = get_all_festivals($pdo);
    $body_parts = get_all_body_parts($pdo);
} else {
    // Handle database connection error, perhaps log it or display a message
    // For now, the dropdowns will just be empty if connection fails.
    error_log("Failed to connect to the database for generator.php.");
}

// Fetch patterns
$patterns = [];
if ($pdo) {
    $patterns = get_patterns_by_category($pdo); // Fetch all patterns initially
} else {
    error_log("Failed to connect to the database for fetching patterns in generator.php.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mehandi Design Generator - Create Your Design</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
        <h1>Mehandi Design Generator</h1>
        <form>
            <div>
                <label for="festival_id">Choose Festival:</label>
                <select name="festival_id" id="festival_id">
                    <option value="">-- Select Festival --</option>
                    <?php if (!empty($festivals)): ?>
                        <?php foreach ($festivals as $festival): ?>
                            <option value="<?php echo htmlspecialchars($festival['id']); ?>">
                                <?php echo htmlspecialchars($festival['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Could not load festivals</option>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label for="body_part_id">Choose Body Part:</label>
                <select name="body_part_id" id="body_part_id">
                    <option value="">-- Select Body Part --</option>
                    <?php if (!empty($body_parts)): ?>
                        <?php foreach ($body_parts as $body_part): ?>
                            <option value="<?php echo htmlspecialchars($body_part['id']); ?>">
                                <?php echo htmlspecialchars($body_part['display_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Could not load body parts</option>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label for="pattern_id">Choose Pattern:</label>
                <select name="pattern_id" id="pattern_id">
                    <option value="">-- Select Pattern --</option>
                    <?php if (!empty($patterns)): ?>
                        <?php foreach ($patterns as $pattern): ?>
                            <option value="<?php echo htmlspecialchars($pattern['id']); ?>">
                                <?php echo htmlspecialchars($pattern['name']); ?> (Category: <?php echo htmlspecialchars($pattern['category_id']); ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Could not load patterns</option>
                    <?php endif; ?>
                </select>
            </div>
            
            <div>
                <!-- Real-time preview of selected body part -->
                <h3>Real-time Preview Placeholder</h3>
                <div id="real-time-preview" style="width:300px; height:300px; border:1px solid #ccc; background-color:#f0f0f0; text-align:center; line-height:300px;">
                    Preview Area
                </div>
            </div>

            <button type="submit">Generate Design</button>
        </form>

        <section id="results">
            <!-- Generated design will be displayed here -->
            <h2>Your Generated Design</h2>
            <div id="generated-design-output" style="width:400px; height:400px; border:1px solid #000; background-color:#e9e9e9; text-align:center; line-height:400px;">
                Design Output Area
            </div>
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
