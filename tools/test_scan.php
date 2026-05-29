<!DOCTYPE html>
<html>

<head>
    <title>Test Scan Page</title>
</head>

<body>
    <h1>Test Page</h1>
    <p>If you can see this, basic PHP/HTML works.</p>
    <script>
        console.log('JavaScript is working');
        alert('Page loaded successfully!');
    </script>

    <?php
    echo "<p>PHP is working: " . date('Y-m-d H:i:s') . "</p>";

    // Try loading the view
    define('BASEPATH', TRUE);
    require_once 'application/config/config.php';

    echo "<p>Config loaded</p>";
    ?>
</body>

</html>