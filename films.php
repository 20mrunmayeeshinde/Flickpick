<?php include('includes/navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Films | FlickPick</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0a0f1c;
            color: #fff;
        }

        .filters {
            margin-top: 100px;
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            padding: 20px;
        }

        select, button {
            padding: 10px 16px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            background-color: #1c1f2e;
            color: white;
        }

        button {
            background-color: #00bfff;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background-color: #0099cc;
        }

        /* Movie container - Grid layout */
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

        /* Mobile adjustments */
        @media (max-width: 600px) {
            .rating {
                font-size: 12px;
                padding: 4px 10px;
            }

            .filters {
                flex-direction: column;
                gap: 10px;
            }

            .movie-container {
                padding: 10px;
            }

            .movie {
                width: 100%;
                height: auto;
                padding: 10px;
                transition: transform 0.2s ease-in-out;
            }

            select, button {
                font-size: 14px;
                padding: 8px;
            }
        }

        /* Navbar styles */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            nav {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 10px;
                gap: 10px;
            }

            nav.active {
                display: flex;
            }

            nav a {
                padding: 10px;
                width: 100%;
                text-align: left;
                font-size: 18px;
            }

            .navbar-container {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="filters">
        <select id="genre">
            <option value="">All Genres</option>
        </select>
        <select id="timeframe">
            <option value="week">This Week</option>
            <option value="month">This Month</option>
            <option value="year">This Year</option>
            <option value="all">All Time</option>
        </select>
        <button onclick="fetchMovies()">Apply Filters</button>
    </div>

    <div class="movie-container" id="movie-container"></div>

    <script>
        const API_KEY = '1200a0a11fb86cb361f19a243268dd38';
        const GENRE_API = `https://api.themoviedb.org/3/genre/movie/list?api_key=${API_KEY}&language=en-US`;
        const IMAGE_PATH = 'https://image.tmdb.org/t/p/w500';

        async function loadGenres() {
            try {
                const res = await fetch(GENRE_API);
                const data = await res.json();
                const genreSelect = document.getElementById("genre");
                data.genres.forEach(genre => {
                    const option = document.createElement("option");
                    option.value = genre.id;
                    option.textContent = genre.name;
                    genreSelect.appendChild(option);
                });
            } catch (err) {
                console.error("Failed to load genres:", err);
            }
        }

        async function fetchMovies() {
            const genreId = document.getElementById("genre").value;
            const timeframe = document.getElementById("timeframe").value;
            const today = new Date();
            let fromDate;

            if (timeframe === "week") {
                fromDate = new Date();
                fromDate.setDate(today.getDate() - 7);
            } else if (timeframe === "month") {
                fromDate = new Date();
                fromDate.setMonth(today.getMonth() - 1);
            } else if (timeframe === "year") {
                fromDate = new Date();
                fromDate.setFullYear(today.getFullYear() - 1);
            } else {
                fromDate = null;
            }

            let url = `https://api.themoviedb.org/3/discover/movie?api_key=${API_KEY}&sort_by=popularity.desc&language=en-US`;

            if (genreId) {
                url += `&with_genres=${genreId}`;
            }

            if (fromDate) {
                const from = fromDate.toISOString().split('T')[0];
                const to = today.toISOString().split('T')[0];
                url += `&primary_release_date.gte=${from}&primary_release_date.lte=${to}`;
            }

            try {
                const res = await fetch(url);
                const data = await res.json();
                const container = document.getElementById("movie-container");
                container.innerHTML = '';

                if (data.results.length === 0) {
                    container.innerHTML = '<p style="color:white; text-align:center; width:100%">No movies found.</p>';
                }

                data.results.forEach(movie => {
                    if (movie.poster_path) {
                        const div = document.createElement("div");
                        div.classList.add("movie");
                        div.innerHTML = `
                            <img src="${IMAGE_PATH + movie.poster_path}" alt="${movie.title}">
                            <div class="rating">⭐ ${movie.vote_average.toFixed(1)}</div>
                        `;
                        div.onclick = () => window.location.href = `movie.php?id=${movie.id}`;
                        container.appendChild(div);
                    }
                });
            } catch (err) {
                console.error("Error fetching movies:", err);
            }
        }

        loadGenres();
        fetchMovies();
    </script>
</body>
</html>
