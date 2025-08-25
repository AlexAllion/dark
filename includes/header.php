<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Магазин'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h1, h2 { color: #333; }
        .collection-group { margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        .collection-name { font-size: 1.8em; font-weight: bold; margin-bottom: 15px; color: #555; }
        .products-grid { display: flex; flex-wrap: wrap; gap: 20px; }
        .product-card {
            width: calc(33.333% - 20px); /* 3 колонки с отступами */
            border: 1px solid #ddd;
            padding: 15px;
            box-sizing: border-box;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .product-card h3 { margin-top: 0; margin-bottom: 10px; font-size: 1.2em; }
        .product-card h3 a { text-decoration: none; color: #007bff; }
        .product-card p { margin: 5px 0; color: #666; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: all 0.2s ease-in-out; }

        @media (max-width: 768px) {
            .product-card {
                width: calc(50% - 20px); /* 2 колонки на средних экранах */
            }
        }
        @media (max-width: 480px) {
            .product-card {
                width: 100%; /* 1 колонка на маленьких экранах */
            }
        }
        .back-link { margin-top: 20px; display: block; }
    </style>
</head>
<body>
    <div class="container">
