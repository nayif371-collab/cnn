<?php
// Example articles array
$articles = [
    [
        'title' => 'Breaking News: Market Hits Record High',
        'description' => 'The stock market reached a record high today amid investor optimism.',
        'image' => 'images/market.jpg',
        'category' => 'Business',
        'date' => 'August 20, 2025'
    ],
    [
        'title' => 'Tech Giant Unveils New Smartphone',
        'description' => 'The latest model features an advanced camera and longer battery life.',
        'image' => 'images/tech.jpg',
        'category' => 'Technology',
        'date' => 'August 18, 2025'
    ],
    [
        'title' => 'Olympics 2025: Medal Count So Far',
        'description' => 'Countries battle it out on the leaderboard as the games continue.',
        'image' => 'images/olympics.jpg',
        'category' => 'Sports',
        'date' => 'August 19, 2025'
    ],
];
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CNN Clone - index.php only</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }
        header {
            background-color: #cc0000;
            color: white;
            padding: 15px 30px;
            font-size: 24px;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .article {
            background: white;
            display: flex;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .article img {
            width: 250px;
            height: auto;
            object-fit: cover;
        }
        .article-content {
            padding: 20px;
            flex: 1;
        }
        .article h2 {
            margin-top: 0;
            color: #cc0000;
        }
        .meta {
            font-size: 14px;
            color: #777;
            margin-bottom: 10px;
        }
        footer {
            background: #222;
            color: #aaa;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>
 
<header>CNN Clone</header>
 
<div class="container">
    <?php foreach($articles as $article): ?>
        <div class="article">
            <img src="<?php echo $article['image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
            <div class="article-content">
                <div class="meta">
                    <?php echo $article['category']; ?> | <?php echo $article['date']; ?>
                </div>
                <h2><?php echo $article['title']; ?></h2>
                <p><?php echo $article['description']; ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>
 
<footer>
    &copy; <?php echo date('Y'); ?> CNN Clone. All rights reserved.
</footer>
 
</body>
</html>
