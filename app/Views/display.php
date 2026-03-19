<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <h4>Original</h4>
    <img src="<?= base_url($input_file) ?>" alt="Original Image">
    <h4>Processed</h4>
    <img src="<?= base_url($output_file) ?>" alt="Processed Image">
</body>
</html>