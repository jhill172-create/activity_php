<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exploring WordPress Customization</title>
</head>
<body>
    <h1>Exploring WordPress Customization</h1>
    <p>Joshua Hill</p>
    <p><?php echo date("F j, Y"); ?></p>

    <?php
        // Define variables
        $theme = "Astra";
        $plugins = 12;
        $is_active = true;

        // User-defined function
        function describeSite($themeName, $pluginCount) {
            return "Your site is using the $themeName theme with $pluginCount active plugins.";
        }

        // Display results
        echo "<h2>" . describeSite($theme, $plugins) . "</h2>";

        // Echo a paragraph comparing JS and PHP
        echo "<p>While JavaScript runs in the browser to make websites interactive, PHP runs on the server to manage content a
