<?php
require "configDB.php";

$query = "SELECT * FROM reviews 
          WHERE review_status = 'Принят' 
          ORDER BY review_rating DESC, review_created_at DESC 
          LIMIT 3";

$stmt = $pdo->prepare($query);
$stmt->execute();
$reviews = $stmt->fetchAll();
?>

<?php foreach ($reviews as $review): ?>
<div class="col-md-4 mb-4">
    <div class="review-card">
        <div class="review-header">
            <div class="review-avatar">
                <?php 
                $name_parts = explode(' ', $review['review_author']);
                $initials = '';
                foreach ($name_parts as $part) {
                    $initials .= mb_substr($part, 0, 1, 'UTF-8');
                }
                echo htmlspecialchars($initials ?: '?');
                ?>
            </div>
            <div class="review-author">
                <h4><?php echo htmlspecialchars($review['review_author']); ?></h4>
                <?php if (!empty($review['review_position'])): ?>
                    <p><?php echo htmlspecialchars($review['review_position']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="review-rating">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <?php if ($i <= $review['review_rating']): ?>
                    <i class="fas fa-star"></i>
                <?php else: ?>
                    <i class="far fa-star"></i>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        
        <div class="review-text">
            <?php 
            $paragraphs = explode("\n\n", $review['review_text']);
            foreach ($paragraphs as $paragraph):
                $paragraph = trim($paragraph);
                if (!empty($paragraph)):
            ?>
                <p><?php echo nl2br(htmlspecialchars($paragraph)); ?></p>
            <?php 
                endif;
            endforeach; 
            ?>
        </div>
        
        <div class="review-date">
            <?php 
            $date = new DateTime($review['review_created_at']);
            $months = [
                1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
                5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
                9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря'
            ];
            $day = $date->format('j');
            $month = (int)$date->format('n');
            $year = $date->format('Y');
            echo $day . ' ' . $months[$month] . ' ' . $year;
            ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php if (empty($reviews)): ?>
<div class="col-12 text-center py-5">
    <p class="text-muted">Пока нет одобренных отзывов</p>
</div>
<?php endif; ?>