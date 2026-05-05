<?php
// Process the form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect input data securely
    $recipeName = htmlspecialchars(strip_tags(trim($_POST['recipeName'])));
    $ingredients = htmlspecialchars(strip_tags(trim($_POST['ingredients'])));
    $instructions = htmlspecialchars(strip_tags(trim($_POST['instructions'])));

    // Basic Server-side validation
    if (empty($recipeName) || empty($ingredients) || empty($instructions)) {
        $error = "All fields are required!";
    } else {
        // Format the data
        $newRecipe = [
            'id' => uniqid(),
            'name' => $recipeName,
            'ingredients' => explode(',', $ingredients),
            'instructions' => $instructions,
            'date_added' => date('Y-m-d H:i:s')
        ];

        // Read existing recipes
        $file = 'recipes.json';
        $currentRecipes = [];
        if (file_exists($file)) {
            $json = file_get_contents($file);
            $currentRecipes = json_decode($json, true) ?? [];
        }

        // Add new recipe and save to the flat-file JSON database
        $currentRecipes[] = $newRecipe;
        file_put_contents($file, json_encode($currentRecipes, JSON_PRETTY_PRINT));
        
        $success = "Recipe '$recipeName' saved successfully!";
    }
} else {
    // Redirect back if accessed directly without POST
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Processing Recipe...</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Recipe Processing</h1>
    </header>
    <main>
        <section class="form-section" style="text-align: center;">
            <?php if (isset($error)): ?>
                <h2 style="color: red;">Error</h2>
                <p><?php echo $error; ?></p>
            <?php elseif (isset($success)): ?>
                <h2 style="color: var(--secondary-color);">Success!</h2>
                <p><?php echo $success; ?></p>
                <div class="recipe-card" style="text-align: left;">
                    <h3><?php echo $recipeName; ?></h3>
                    <p><strong>Ingredients:</strong></p>
                    <ul>
                        <?php foreach($newRecipe['ingredients'] as $ing): ?>
                            <li><?php echo trim($ing); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Instructions:</strong></p>
                    <p><?php echo nl2br($newRecipe['instructions']); ?></p>
                </div>
            <?php endif; ?>
            <br>
            <a href="index.html"><button>Back to Home</button></a>
        </section>
    </main>
</body>
</html>
