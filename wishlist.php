<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FLICKPICK - Watchlist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #0a0f1e;
            color: #e0e0e0;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        h1 {
            text-align: center;
            margin-top: 80px;
            font-family: 'Cinzel Decorative', serif;
            font-size: 42px;
            color: #00bfff;
            text-shadow: 0 0 12px rgba(0, 191, 255, 0.8);
        }

        .wishlist-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 30px;
        }

        .movie-card {
            position: relative;
            background-color: #0d1a2d;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 0 12px rgba(0, 191, 255, 0.12), 0 0 20px rgba(0, 191, 255, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            animation: fadeInUp 0.6s ease forwards;
        }

        .movie-card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.2), 0 0 30px rgba(0, 191, 255, 0.1);
        }

        .movie-card img {
            width: 100%;
            height: 270px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .movie-card:hover img {
            transform: scale(1.07);
        }

        .movie-title {
            padding: 14px 10px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            color: #ffffff;
        }

        .remove-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(160, 13, 13, 0.9);
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            z-index: 2;
        }

        .movie-card:hover .remove-btn {
            opacity: 1;
            pointer-events: auto;
        }

        .no-movies {
    text-align: center;
    margin-top: 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
    animation: fadeIn 0.8s ease forwards;
}

.empty-image {
    width: 220px;
    max-width: 90%;
    margin-bottom: 25px;
    opacity: 0.85;
    filter: drop-shadow(0 0 8px rgba(0, 191, 255, 0.12));
}

.empty-text {
    font-size: 20px;
    color: #ccc;
    line-height: 1.6;
    font-weight: 500;
    text-shadow: 0 0 4px rgba(255,255,255,0.05);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}


        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<?php include './includes/navbar.php'; ?>

<h1>Your Watchlist</h1>

<div class="wishlist-container" id="wishlist-container">
    <!-- AJAX-injected movie cards will load here -->
</div>

<div class="no-movies" id="no-movies" style="display:none;">
    <img src="https://www.freeiconspng.com/uploads/movie-icon-27.png" alt="Empty watchlist" class="empty-image" />
    <div class="empty-text">
        Your watchlist is feeling a little lonely.<br>
        Start adding movies to keep track of what you love!
    </div>
</div>


<script>
function renderWishlist(movies) {
    const container = document.getElementById("wishlist-container");
    container.innerHTML = "";

    if (movies.length === 0) {
        document.getElementById("no-movies").style.display = "flex";
        return;
    }

    document.getElementById("no-movies").style.display = "none";

    movies.forEach((movie, index) => {
        const card = document.createElement("div");
        card.className = "movie-card";
        card.id = `movie-${movie.movie_id}`;
        card.style.animationDelay = `${index * 0.1}s`;

        card.innerHTML = `
            <img src="https://image.tmdb.org/t/p/w500${movie.poster_path}" alt="${movie.title}">
            <button class="remove-btn" onclick="removeFromWishlist(${movie.movie_id})">Remove</button>
            <div class="movie-title">${movie.title}</div>
        `;

        container.appendChild(card);
    });
}

function loadWishlist() {
    fetch("includes/fetch_wishlist.php")
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderWishlist(data.wishlist);
            } else {
                console.error(data.message);
            }
        })
        .catch(err => {
            console.error("Error loading wishlist", err);
        });
}

function removeFromWishlist(movieId) {
    if (!confirm("Are you sure you want to remove this movie from your watchlist?")) return;

    fetch("includes/remove_from_wishlist.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ movie_id: movieId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const card = document.getElementById("movie-" + movieId);
            if (card) card.remove();

            if (document.querySelectorAll('.movie-card').length === 0) {
                document.getElementById("no-movies").style.display = "flex";
            }
        } else {
            alert(data.message || "Failed to remove movie.");
        }
    })
    .catch(err => {
        alert("Error removing from wishlist.");
        console.error(err);
    });
}

window.addEventListener("DOMContentLoaded", loadWishlist);
</script>

</body>
</html>
