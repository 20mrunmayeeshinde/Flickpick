<?php
session_start();
require 'includes/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: Movie ID not specified.");
}

$movie_id = intval($_GET['id']);
$api_key = "1200a0a11fb86cb361f19a243268dd38";
$api_url = "https://api.themoviedb.org/3/movie/$movie_id?api_key=$api_key&language=en-US&append_to_response=credits";

$movie_data = json_decode(file_get_contents($api_url), true);
if (!$movie_data) {
    die("Error fetching movie details.");
}

$title = $movie_data['title'];
$poster = $movie_data['poster_path'] ? "https://image.tmdb.org/t/p/w500" . $movie_data['poster_path'] : "assets/no-image.jpg";
$poster_path_db = $movie_data['poster_path'];
$backdrop = $movie_data['backdrop_path'] ? "https://image.tmdb.org/t/p/original" . $movie_data['backdrop_path'] : "assets/no-backdrop.jpg";
$overview = $movie_data['overview'] ? nl2br(htmlspecialchars($movie_data['overview'])) : "No overview available.";
$cast = array_slice($movie_data['credits']['cast'], 0, 6);

// Fetch reviews by movie_id (updated from movie_title)
$stmt = $conn->prepare("SELECT users.username, reviews.review_text, reviews.created_at 
                        FROM reviews 
                        INNER JOIN users ON reviews.user_id = users.id 
                        WHERE reviews.movie_id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();
$reviews = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Check wishlist status
$is_in_wishlist = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND movie_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $movie_id);
    $stmt->execute();
    $stmt->store_result();
    $is_in_wishlist = $stmt->num_rows > 0;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?> - FlickPick</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: #0b1120;
            color: #e0e0e0;
        }
        .navbar.transparent-navbar {
            background: transparent;
            position: absolute;
            width: 100%;
            z-index: 100;
        }
        .hero {
            position: relative;
            height: 520px;
            background: url('<?= $backdrop ?>') center/cover no-repeat;
        }
        .overlay {
            background: rgba(0, 0, 0, 0.75);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 40px 10%;
        }
        .poster img {
            border-radius: 16px;
            width: 280px;
            box-shadow: 0 0 30px rgba(0, 191, 255, 0.6);
        }
        .movie-info {
            max-width: 60%;
        }
        .movie-info h1 {
            font-size: 3rem;
            color: #F0F8FF;
            margin-bottom: 15px;
        }
        .wishlist-btn {
            background: #00bfff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 8px;
            color: #0a0f1e;
            cursor: pointer;
            transition: background 0.3s;
        }
        .wishlist-btn:hover {
            background: #009acd;
        }
        .wishlist-btn.added {
            background-color: #4caf50;
            color: #fff;
            cursor: default;
        }
        .section {
            margin: 40px auto;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            padding: 30px;
        }
        h2 {
            color: #00bfff;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        p {
            line-height: 1.6;
        }
        .cast-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .cast-card {
            width: 120px;
            text-align: center;
        }
        .cast-card img {
            width: 100%;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .cast-card img:hover {
            transform: scale(1.1);
        }
        .review {
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }
        .review strong {
            color: #00bfff;
        }
        .review-form textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            background: #0a0f1e;
            border: 1px solid #00bfff;
            border-radius: 8px;
            color: #fff;
            resize: none;
        }
        .review-form button {
            margin-top: 10px;
            padding: 10px 20px;
            background: #00bfff;
            border: none;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }
        .review-form button:hover {
            background: #008ecf;
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const navbar = document.querySelector('.navbar');
        if (navbar) navbar.classList.add('transparent-navbar');
    });
</script>

<div class="hero">
    <div class="overlay">
        <div class="poster">
            <img src="<?= $poster ?>" alt="<?= htmlspecialchars($title) ?>">
        </div>
        <div class="movie-info">
            <h1><?= htmlspecialchars($title) ?></h1>
            <?php if (isset($_SESSION['user_id'])): ?>
                <button id="wishlist-btn"
                        class="wishlist-btn <?= $is_in_wishlist ? 'added' : '' ?>"
                        onclick="addToWishlist(<?= $movie_id ?>, '<?= addslashes($title) ?>', '<?= addslashes($poster_path_db) ?>')"
                        <?= $is_in_wishlist ? 'disabled' : '' ?>>
                    <?= $is_in_wishlist ? '✔ In Watchlist' : '★ Add to Watchlist' ?>
                </button>
            <?php else: ?>
                <p><a href="auth/login.php" style="color: #00bfff;">Log in</a> to add to your watchlist.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="section">
    <h2>Synopsis</h2>
    <p><?= $overview ?></p>
</div>

<div class="section">
    <h2>Top Cast</h2>
    <div class="cast-grid">
        <?php foreach ($cast as $actor): ?>
            <div class="cast-card">
                <img src="<?= $actor['profile_path'] ? 'https://image.tmdb.org/t/p/w185' . $actor['profile_path'] : 'assets/pfp.jpg' ?>"
                     alt="<?= htmlspecialchars($actor['name']) ?>">
                <p><?= htmlspecialchars($actor['name']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="section">
    <h2>User Reviews</h2>
    <div id="reviews-list">
        <?php if ($reviews): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review">
                    <strong><?= htmlspecialchars($review['username']); ?></strong>
                    <p><?= nl2br(htmlspecialchars($review['review_text'])); ?></p>
                    <small><?= $review['created_at']; ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No reviews yet. Be the first to review!</p>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="review-form">
            <h3>Add Your Review</h3>
            <textarea id="review-text" placeholder="Write your review here..."></textarea>
            <button onclick="submitReview()">Submit Review</button>
        </div>
    <?php endif; ?>
</div>

<script>
function addToWishlist(movieId, title, posterPath) {
    const btn = document.getElementById("wishlist-btn");
    if (btn.classList.contains("added")) return;

    fetch('includes/add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ movie_id: movieId, title: title, poster_path: posterPath })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            btn.textContent = '✔ In Wishlist';
            btn.classList.add('added');
            btn.disabled = true;
        }
    })
    .catch(err => {
        alert("Something went wrong. Try again later.");
        console.error(err);
    });
}

function submitReview() {
    const reviewText = document.getElementById("review-text").value.trim();
    if (reviewText.length === 0) {
        alert("Please write something before submitting.");
        return;
    }

    fetch('includes/submit_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            movie_title: "<?= addslashes($title) ?>",
            movie_id: <?= $movie_id ?>,
            review_text: reviewText
        })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            location.reload();
        }
    })
    .catch(err => {
        alert("Error submitting review.");
        console.error(err);
    });
}
</script>

</body>
</html>
