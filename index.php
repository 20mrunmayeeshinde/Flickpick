<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLICKPICK - Discover Movies</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        /* General Page Styling */
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #0a0f1e;
            color: #e0e0e0;
            overflow-x: hidden;
        }

        /* Video Section */
        .video-container {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Overlay */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-direction: column;
        }

        /* Hero Text */
        .overlay h1 {
            font-family: 'Cinzel Decorative', serif;
            font-size: 55px;
            font-weight: 700;
            color: #00bfff;
            text-shadow: 2px 2px 10px rgba(0, 191, 255, 0.8);
            margin: 0;
        }

        .overlay p {
            font-family: 'Great Vibes', cursive;
            font-size: 30px;
            color: #e0e0e0;
            margin-top: 10px;
        }

        /* Movie Grid */
        .movie-container {
            background-color: #0a0f1e;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px;
            justify-content: center;
            max-width: 100vw;
            overflow-x: hidden;
        }

        .movie {
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease-in-out;
            border-radius: 10px;
            overflow: hidden;
            background-color: #081018;
            box-shadow: 0 4px 8px #1a2b4c;
        }

        .movie:hover {
            transform: scale(1.05);
        }

        .movie img {
            width: 100%;
            border-radius: 10px;
            display: block;
        }

        /* Rating Badge */
        .rating {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: #0096ff;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            color: #e0e0e0;
        }

        /* Trending Movies Title */
        .trending-title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #00bfff;
        
            margin-top: 30px;
            margin-bottom: 20px;
        }

        /* About & Contact */
#about, #contact {
    padding: 40px 20px;
    background-color: #0a0f1e;
    text-align: center;
}

#about h2, #contact h2 {
    font-size: 28px;
    color: #00bfff;
    margin-bottom: 20px;
}

#about p, #contact p {
    max-width: 800px;
    margin: 0 auto 10px;
    font-size: 18px;
    color: #e0e0e0;
    line-height: 1.6;
}

#contact a {
    color: #00bfff;
    text-decoration: none;
}

    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>  

    <!-- Video Section -->
    <div class="video-container">
        <video autoplay loop muted>
            <source src="./assets/background video crop.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="overlay">
            <h1>FLICKPICK</h1>
            <p>Review. Rate. Rave.</p>
        </div>
    </div>
     
    <section id="trending-movies">
        
    <!-- Trending Movies Section -->
    <h2 class="trending-title">Trending Movies</h2>

<!-- Movie Grid -->
<div class="movie-container" id="movie-container"></div>

<!-- About Section -->
<section id="about">
    <h2>About Us</h2>
    <p>
        Welcome to FlickPick — your ultimate destination for honest, witty, and unfiltered movie reviews!
        Whether you’re a film fanatic, a casual viewer, or just looking for your next weekend watch,
        FlickPick has got your back.

        We’re a bunch of movie buffs who live for plot twists, iconic one-liners, and the occasional popcorn spill.
        From blockbusters to hidden gems, we break down films the way friends do – with passion, humor,
        and just the right amount of sass.

        At FlickPick, it’s not just about the stars ⭐ it’s about storytelling, vibes, and the feels.
        So stick around, drop your own reviews, and join the ever-growing FlickPick fam.

        Let’s keep it real. Let’s keep it reel.
    </p>
</section>

<!-- Contact Section -->
<section id="contact">
    <h2>Contact Info</h2>
    <p>📧 Email: <a href="mailto:info@flickpick.com">info@flickpick.com</a></p>
    <p>📍 Address: 123 Cinema Lane, Filmtown, CA 90210</p>
    <p>📞 Phone: (310) 555-1234</p>
</section>

<!-- JavaScript -->
<script>
    const API_KEY = '1200a0a11fb86cb361f19a243268dd38'; // Replace with your TMDb API key
    const API_URL = `https://api.themoviedb.org/3/movie/popular?api_key=${API_KEY}&language=en-US&page=1`;
    const IMAGE_PATH = 'https://image.tmdb.org/t/p/w500';

    async function fetchMovies() {
        try {
            const response = await fetch(API_URL);
            const data = await response.json();
            const movies = data.results;

            const container = document.getElementById("movie-container");
            container.innerHTML = '';

            movies.forEach(movie => {
                const movieDiv = document.createElement("div");
                movieDiv.classList.add("movie");
                movieDiv.innerHTML = `
                    <img src="${IMAGE_PATH + movie.poster_path}" alt="${movie.title}">
                    <div class="rating">⭐ ${movie.vote_average.toFixed(1)}</div>
                `;
                movieDiv.addEventListener("click", () => {
                    window.location.href = `movie.php?id=${movie.id}`;
                });
                container.appendChild(movieDiv);
            });
        } catch (error) {
            console.error("Error fetching movies:", error);
        }
    }

    fetchMovies();
</script>
    </section>

</body>
</html>





