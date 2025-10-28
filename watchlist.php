<?php

require_once 'php/includes/sessions.php';

require_once 'php/includes/db_connect.php';
if (!isLoggedIn()) {
    header("Location: login.html?error=accessdenied");
    exit();
}
requireLogin();
$user_id = $_SESSION['user_id'];
$watchlist_movies = [];

$sql = "SELECT m.id, m.title, m.poster_url, m.release_year, m.description
        FROM movies m
        JOIN watchlist_items wi ON m.id = wi.movie_id
        WHERE wi.user_id = ?
        ORDER BY wi.added_at DESC";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $watchlist_movies[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watchlist - Light Movies</title>
    <link rel="icon" href="images/iconita.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/movies.css"> <style>
        .watchlist-grid {
            padding: 40px 30px;
        }
        .watchlist-grid h2 {
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }
        .movie-card1 {
            position: relative;
        }
        .remove-watchlist-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: rgba(200, 0, 0, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 16px;
            line-height: 30px;
            text-align: center;
            cursor: pointer;
            z-index: 10;
        }
        .remove-watchlist-btn:hover {
            background-color: rgba(255, 0, 0, 1);
        }
    </style>
</head>
<body class="dark">

    <nav class="navbar">
        <div class="navbar-logo">🎬 Light Movies</div>
        <div class="menu-toggle" id="menu-toggle">☰</div>
        <ul class="navbar-links" id="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="descriptions.php">Film Descriptions</a></li>
            <li><a href="watchlist.php" class="active" style="color: var(--highlight-color);">Watchlist</a></li>
            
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

    <section class="watchlist-grid">
        <h2>My Watchlist</h2>
        <?php if (empty($watchlist_movies)): ?>
            <p>Your watchlist is empty. Add movies from the details pages!</p>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($watchlist_movies as $movie): ?>
                    <div class="movie-card2">
                        <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?> Poster" />
                        <h3><?php echo htmlspecialchars($movie['title']); ?> (<?php echo htmlspecialchars($movie['release_year']); ?>)</h3>
                        <form action="php/remove_from_watchlist.php" method="POST" style="display: inline;">
                            <input type="hidden" name="movie_id" value="<?php echo $movie['id']; ?>">
                            <button type="submit" class="remove-watchlist-btn" title="Remove from watchlist">&times;</button>
                        </form>
                        </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Light Movies. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
    <?php if (isLoggedIn()): ?>
    <script>
        document.querySelectorAll('.remove-watchlist-btn').forEach(button => {
            button.addEventListener('click', function(event) {
                if (!confirm('Are you sure you want to delete this movie from your watchlist?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>