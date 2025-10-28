<?php

require_once 'php/includes/db_connect.php';
require_once 'php/includes/sessions.php';

$sql = "SELECT id, title, description, poster_url, release_year FROM movies ORDER BY release_year DESC, title ASC";
$result = $conn->query($sql);

$movies = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $movies[] = $row;
    }
} elseif ($result === false) {
    error_log("Loading Error: " . $conn->error);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All the movies - Light Movies</title>
    <link rel="icon" href="images/iconita.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/descriptions.css">
</head>
<body class="dark"> <nav class="navbar">
        <div class="navbar-logo">🎬 Light Movies</div>
        <div class="menu-toggle" id="menu-toggle">☰</div>
        <ul class="navbar-links" id="nav-links">
          <li><a href="index.html">Home</a></li>
          <li><a href="descriptions.php" style="color: var(--highlight-color);">Film Descriptions</a></li>
          <li><a href="watchlist.php">Watchlist</a></li>

        </ul>
        <div class="navbar-right">
          <div class="navbar-search">
            <input type="text" placeholder="Search movies..." />
          </div>
          <?php if (isLoggedIn()): ?>
                <span style="color: var(--text-color); margin-right: 10px;">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="php/logout.php" class="login-btn" style="text-decoration:none;">Logout</a>
            <?php else: ?>
                <button class="login-btn" onclick="window.location.href='login.html'">Login</button>
            <?php endif; ?>
          <button class="theme-toggle" id="theme-toggle">🌙</button>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">Movies Catalog</h1>

        <?php if (isset($db_error_message)): ?>
            <p class="no-movies" style="color: red;"><?php echo htmlspecialchars($db_error_message); ?></p>
        <?php elseif (empty($movies)): ?>
            <p class="no-movies">There are no movies</p>
        <?php else: ?>
            <?php foreach ($movies as $movie): ?>
                <div class="movie-list-item" id = "<?php echo htmlspecialchars($movie['id']); ?>">
                    <div class="movie-list-item-poster">
                        <?php if (!empty($movie['poster_url'])): ?>
                            <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="Poster <?php echo htmlspecialchars($movie['title']); ?>">
                        <?php else: ?>
                            <img src="path/to/default-poster.png" alt="Poster indisponibil"> <?php endif; ?>
                    </div>
                    <div class="movie-list-item-info">
                        <h3>
                            <?php echo htmlspecialchars($movie['title']); ?>
                            </h3>
                        <?php if (!empty($movie['release_year'])): ?>
                            <p class="release-year">Release year: <?php echo htmlspecialchars($movie['release_year']); ?></p>
                        <?php endif; ?>
                        <p class="description">
                            <?php
                                echo !empty($movie['description']) ? nl2br(htmlspecialchars($movie['description'])) : 'Descriere indisponibilă.';
                            ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>&copy; <span id="currentYear"></span> Light Movies. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const currentYearSpan = document.getElementById("currentYear");
            if (currentYearSpan) {
                currentYearSpan.textContent = new Date().getFullYear();
            }

            const movieCards = document.querySelectorAll('.movie-list-item');

            movieCards.forEach(card => {
            card.addEventListener('click', function() {
            const movieId = this.id;

            if (!movieId) {
                console.error('Movie ID not found on card:', this);
                alert('Could not add to watchlist. Movie ID is missing.');
                return;
            }

            fetch('php/check_session.php')
            .then(response => response.json())
            .then(data => {
                if (data.loggedIn) {
                    fetch('php/add_to_watchlist.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `movie_id=${encodeURIComponent(movieId)}`
                    })
                    .then(response => response.json())
                    .then(watchlistData => {
                        if (watchlistData.success) {
                            alert(watchlistData.message);
                        } else {
                            alert('Error: ' + watchlistData.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error adding to watchlist:', error);
                        alert('An error occurred while adding to watchlist.');
                    });
                } else {
                    window.location.href = 'login.html';
                }
                })
                .catch(error => {
                    console.error('Error checking session:', error);
                    alert('An error occurred while checking login status.');
                });
                });
            });
        });
        // const moviesLinkElement = Array.from(navLinksUl.querySelectorAll('li a')).find(a => a.textContent.trim().toLowerCase() === "movies")?.parentElement;
        // if(moviesLinkElement) {
        //     moviesLinkElement.insertAdjacentElement('afterend', allMoviesLi);
        // } else {
        //     navLinksUl.appendChild(allMoviesLi);
        // }
    </script>
</body>
</html>