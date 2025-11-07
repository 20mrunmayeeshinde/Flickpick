<?php
session_start();
require 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

// Fetch reviews (include movie_id)
$stmt = $conn->prepare("SELECT id, movie_id, movie_title, review_text, created_at FROM reviews WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$review_result = $stmt->get_result();
$reviews = $review_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($user['username']) ?>'s Profile - FlickPick</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background-color: #0a0f1e;
            font-family: 'Poppins', sans-serif;
            color: #e0e0e0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1%, transparent 1%);
            background-size: 10px 10px;
        }
        .container {
            max-width: 1200px;
            margin: 100px auto 60px;
            padding: 20px 40px;
            background: linear-gradient(145deg, #0a0f1e, #0f1628);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }
        h1, h2 {
            color: #00bfff;
            margin-bottom: 20px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
        }
        .user-info img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 2px solid #00bfff;
        }
        .user-meta p {
            margin: 6px 0;
            font-size: 16px;
            color: #ccc;
        }
        .reviews-section {
            margin-top: 40px;
        }
        .review-card {
            position: relative;
            display: flex;
            gap: 20px;
            align-items: flex-start;
            background: linear-gradient(145deg, #101820, #1a2b4c);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s ease;
        }
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.6), 0 0 16px rgba(0, 191, 255, 0.2);
        }
        .poster img {
            width: 120px;
            height: 180px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.6);
        }
        .review-details {
            flex: 1;
        }
        .review-details h3 {
            color: #00bfff;
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        .review-details p {
            line-height: 1.6;
            font-size: 1rem;
            color: #c0c0c0;
        }
        .review-details small {
            display: block;
            margin-top: 10px;
            font-size: 0.85rem;
            color: #999;
        }
        .no-reviews {
            color: #aaa;
            font-style: italic;
        }
        .delete-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 0, 0, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            font-size: 18px;
            cursor: pointer;
            display: none;
            transition: background 0.3s;
            z-index: 10;
        }
        .review-card:hover .delete-btn {
            display: block;
        }
        .delete-btn:hover {
            background: red;
        }
        @media screen and (max-width: 768px) {
            .review-card {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .poster img {
                width: 100px;
                height: 150px;
            }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container">
    <h1>Welcome, <?= htmlspecialchars($user['username']) ?>!</h1>

    <div class="user-info">
        <img src="assets/pfp.jpg" alt="Profile Picture">
        <div class="user-meta">
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Member since:</strong> <?= date("F Y", strtotime($user['created_at'])) ?></p>
        </div>
    </div>

    <div class="reviews-section">
        <h2>Your Reviews</h2>
        <?php if (!empty($reviews)): ?>
            <?php
            $tmdbApiKey = '1200a0a11fb86cb361f19a243268dd38';
            foreach ($reviews as $review):
                $posterPath = 'assets/default-poster.jpg';
                if (!empty($review['movie_id'])) {
                    $movieDetailsUrl = "https://api.themoviedb.org/3/movie/{$review['movie_id']}?api_key=$tmdbApiKey";
                    $movieData = @file_get_contents($movieDetailsUrl);
                    if ($movieData !== false) {
                        $movieData = json_decode($movieData, true);
                        if (!empty($movieData['poster_path'])) {
                            $posterPath = 'https://image.tmdb.org/t/p/w200' . $movieData['poster_path'];
                        }
                    }
                }
            ?>
                <div class="review-card" data-review-id="<?= $review['id'] ?>">
                    <div class="poster">
                        <img src="<?= $posterPath ?>" alt="Poster for <?= htmlspecialchars($review['movie_title']) ?>">
                    </div>
                    <div class="review-details">
                        <h3><?= htmlspecialchars($review['movie_title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($review['review_text'])) ?></p>
                        <small>Posted on <?= date("F j, Y", strtotime($review['created_at'])) ?></small>
                    </div>
                    <button class="delete-btn" data-review-id="<?= $review['id'] ?>">&times;</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-reviews">You haven't posted any reviews yet.</p>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function (e) {
        e.preventDefault();
        const reviewId = this.dataset.reviewId;

        if (!confirm("Are you sure you want to delete this review?")) return;

        fetch('includes/delete_review.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + reviewId
        })
        .then(res => res.text())
        .then(response => {
            if (response.trim() === 'success') {
                document.querySelector(`.review-card[data-review-id="${reviewId}"]`).remove();
            } else {
                alert("Failed to delete review.");
            }
        });
    });
});
</script>

</body>
</html>
