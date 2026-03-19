<?php
require 'db.php';

$sections = ['سياسة', 'رياضة', 'تكنولوجيا', 'ترفيه'];

foreach ($sections as $section) {
    $escaped = mysqli_real_escape_string($conn, $section);

    $query = "
        SELECT a.article_id, a.title, a.content, a.published_date, a.image_url
        FROM articles a
        JOIN categories c ON a.category_id = c.category_id
        WHERE c.category_name = '$escaped'
        ORDER BY a.published_date DESC
        LIMIT 3
    ";

    $result = mysqli_query($conn, $query);

    echo "<div class='category-section'>";
    echo "<h3>🗂️ $section</h3>";
    echo "<div class='news-container'>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='news-card'>";

        // ✅ الصورة إن وُجدت
        if (!empty($row['image_url'])) {
    echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="صورة الخبر">';
}


        echo "<div class='news-content'>";
        echo "<h4><a href='article.php?id=" . $row['article_id'] . "'>" . htmlspecialchars($row['title']) . "</a></h4>";
        echo "<p>" . htmlspecialchars(mb_substr($row['content'], 0, 100)) . "...</p>";
        echo "<p><small>🕒 " . htmlspecialchars($row['published_date']) . "</small></p>";
        echo "</div>"; // close news-content
        echo "</div>"; // close news-card
    }

    echo "</div>"; // close news-container
    echo "<a class='more-link' href='php/category.php?category=" . urlencode($section) . "'>📄 عرض المزيد من $section</a>";
    echo "<hr></div>"; // close category-section
}

