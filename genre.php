<?php
header('Content-Type: text/html; charset=UTF-8');
require_once 'config.php';
require_once 'auth.php';

$genre = $_GET['genre'] ?? '';

// If no genre specified, show all genres list
if(empty($genre)) {
    // Get all unique genres
    $stmt = $pdo->query("SELECT DISTINCT genres FROM anime WHERE genres IS NOT NULL AND genres != ''");
    $allGenres = [];
    while($row = $stmt->fetch()) {
        $genres = explode(',', $row['genres']);
        foreach($genres as $g) {
            $g = trim($g);
            if(!empty($g) && !in_array($g, $allGenres)) {
                $allGenres[] = $g;
            }
        }
    }
    sort($allGenres);
    
    $page_title = "All Genres";
    $showGenresList = true;
    $animeList = [];
} else {
    // Get anime with this genre
    $stmt = $pdo->prepare("SELECT * FROM anime WHERE FIND_IN_SET(?, REPLACE(genres, ', ', ',')) > 0 ORDER BY id DESC");
    $stmt->execute([$genre]);
    $animeList = $stmt->fetchAll();
    
    $page_title = ucfirst($genre) . " Anime";
    $showGenresList = false;
}
require_once 'header.php';
?>

<style>
/* Lucide Icons */
[data-lucide] {
  width: 22px;
  height: 22px;
  stroke: currentColor;
  stroke-width: 2;
  fill: none;
  vertical-align: middle;
  display: inline-block;
  transition: transform .2s ease;
}

button:hover [data-lucide],
a:hover [data-lucide] {
  transform: scale(1.10);
}

.icon-sm [data-lucide] { width: 16px; height: 16px; }
.icon-md [data-lucide] { width: 18px; height: 18px; }
.icon-lg [data-lucide] { width: 26px; height: 26px; }

/* Genre Page Styles */
.genre-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 60px 0;
    text-align: center;
    margin-bottom: 40px;
}

.genre-hero h1 {
    color: #fff;
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.genre-hero p {
    color: rgba(255,255,255,0.9);
    font-size: 16px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    font-size: 15px;
    background: #fff;
    color: #333;
    padding: 12px 20px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
}

.breadcrumb a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 2px;
    transition: color 0.3s ease;
}

.breadcrumb a:hover {
    color: #764ba2;
}

.breadcrumb i {
    color: #999;
    font-size: 13px;
}

.breadcrumb span {
    color: #666;
    font-weight: 500;
}

/* Anime Grid */
.anime-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
}

@media (max-width: 768px) {
    .anime-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 15px;
    }
}

@media (min-width: 1200px) {
    .anime-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    }
}

/* Anime Card */
.anime-card {
    background: transparent;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #333;
    position: relative;
}

/* Card Image Container */
.anime-card-image {
    position: relative;
    padding-top: 140%;
    overflow: hidden;
    border-radius: 12px;
}

.anime-card-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

/* Play Overlay */
.play-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.anime-card:hover .play-overlay {
    opacity: 1;
}

.play-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.95);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    transition: transform 0.3s ease;
}

.anime-card:hover .play-icon {
    transform: scale(1.1);
}

.play-icon i {
    width: 24px;
    height: 24px;
    color: #667eea;
    margin-left: 3px;
}

/* Badge Container */
.badge-container {
    position: absolute;
    top: 6px;
    left: 6px;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 4px;
    max-width: calc(100% - 70px);
}

/* Status Badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 2px;
    padding: 3px 6px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    white-space: nowrap;
    max-width: 100%;
}

.status-badge i {
    width: 10px;
    height: 10px;
    flex-shrink: 0;
}

.status-badge.ongoing {
    background: rgba(59, 130, 246, 0.9);
    color: #ffffff;
}

.status-badge.completed {
    background: rgba(34, 197, 94, 0.9);
    color: #ffffff;
}

/* General badge container */
.feature-badge {
    position: absolute;
    top: -7px;
    right: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    background: transparent;
    border-radius: 8px;
    z-index: 2;
}

/* Remove icon rules */
.feature-badge i {
    display: none;
}

/* GIF style */
.feature-badge .badge-gif {
    height: 35px;
    width: auto;
    display: block;
    object-fit: contain;
}

/* Episode Badge */
.episode-badge {
    position: absolute;
    bottom: -1px;
    right: -2px;
    background: #dc2626;
    color: #ffffff;
    padding: 4px 8px;
    font-size: 16px;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    z-index: 2;
    white-space: nowrap;
    width: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    border-radius: 6px;
    border-top-right-radius: 0;
}

/* Card Info */
.anime-card-info {
    padding: 12px 6px 8px;
    background: transparent;
}

.anime-card-title {
    font-size: 13px;
    font-weight: 600;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 36px;
    line-height: 1.35;
    color: #ffffff;
    text-align: center;
    margin: 0;
    padding: 0 3px;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
}

/* Light Mode */
body.light-mode .anime-card-title,
body:not(.dark-mode) .anime-card-title {
    color: #1f2937;
    text-shadow: 1px 1px 2px rgba(255,255,255,0.8);
}

/* Dark Mode */
body.dark-mode .anime-card-title {
    color: #ffffff;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
}

/* Responsive Design */
@media (max-width: 480px) {
    .anime-card-title {
        font-size: 15px;
    }
}

.no-results {
    text-align: center;
    padding: 60px 20px;
}

.no-results i {
    font-size: 64px;
    color: #ccc;
    margin-bottom: 20px;
}

.no-results h3 {
    color: #666;
    font-size: 24px;
    margin-bottom: 10px;
}

.no-results p {
    color: #999;
    font-size: 16px;
}

/* Dark Mode */
body.dark-mode .genre-hero {
    background: linear-gradient(135deg, #1a0033 0%, #000 100%);
}

body.dark-mode .breadcrumb {
    background: linear-gradient(45deg, #1a0033, #000);
    color: #eee;
    box-shadow: 0 5px 20px rgba(0, 255, 157, 0.15);
}

body.dark-mode .breadcrumb a {
    color: #00ff9d;
}

body.dark-mode .breadcrumb a:hover {
    color: #00c3ff;
}

body.dark-mode .breadcrumb i {
    color: #00ff9d;
}

body.dark-mode .breadcrumb span {
    color: #ccc;
}

body.dark-mode .anime-card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.1);
}

body.dark-mode .anime-card:hover {
    box-shadow: 0 10px 30px rgba(0,255,157,0.2);
}

body.dark-mode .anime-card-title {
    color: #fff;
}

body.dark-mode .anime-card-meta {
    color: #aaa;
}

body.dark-mode .no-results h3 {
    color: #fff;
}

body.dark-mode .no-results p {
    color: #aaa;
}

/* Genres List Grid */
.genres-list-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.genre-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 25px 20px;
    border-radius: 12px;
    text-decoration: none;
    text-align: center;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    box-shadow: 0 5px 20px rgba(102,126,234,0.3);
}

.genre-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(102,126,234,0.5);
}

.genre-card i {
    font-size: 32px;
}

body.dark-mode .genre-card {
    background: linear-gradient(135deg, #1a0033 0%, #4100cd 100%);
    box-shadow: 0 5px 20px rgba(0,255,157,0.2);
}

body.dark-mode .genre-card:hover {
    box-shadow: 0 10px 30px rgba(0,255,157,0.4);
}

@media (max-width: 768px) {
    .genre-hero h1 {
        font-size: 28px;
    }
    
    .genres-list-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .anime-card-title {
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .anime-card-title {
        font-size: 15px;
    }
}

@media (min-width: 1200px) {
    .anime-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    }
}
</style>

<main>
    <?php if($showGenresList): ?>
    <!-- ALL GENRES LIST -->
    <div class="genre-hero">
        <div class="container">
            <h1>
                <i data-lucide="folder"></i>
                Browse All Genres
            </h1>
            <p><?php echo count($allGenres); ?> genres available</p>
        </div>
    </div>

    <div class="container">
        <div class="breadcrumb">
            <a href="/"><i data-lucide="home"></i> Home</a>
            <i data-lucide="chevron-right"></i>
            <span>Genres</span>
        </div>

        <div class="genres-list-grid">
            <?php foreach($allGenres as $g): ?>
            <a href="genre.php?genre=<?php echo urlencode($g); ?>" class="genre-card">
                <i data-lucide="tag"></i>
                <span><?php echo htmlspecialchars($g); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php else: ?>
    <!-- SPECIFIC GENRE ANIME LIST -->
    <div class="genre-hero">
        <div class="container">
            <h1>
                <i data-lucide="tag"></i>
                <?php echo htmlspecialchars(ucfirst($genre)); ?>
            </h1>
            <p><?php echo count($animeList); ?> anime found</p>
        </div>
    </div>

    <div class="container">
        <div class="breadcrumb">
            <a href="/"><i data-lucide="home"></i> Home</a>
            <i data-lucide="chevron-right"></i>
            <a href="genre.php"><i data-lucide="folder"></i> Genres</a>
            <i data-lucide="chevron-right"></i>
            <span><?php echo htmlspecialchars(ucfirst($genre)); ?></span>
        </div>

        <?php if(count($animeList) > 0): ?>
        <div class="anime-grid">
            <?php foreach($animeList as $anime): ?>
<?php 
// Simple link to anime details page
$cardLink = "anime.php?slug=" . $anime['slug'];
?>

<a href="<?php echo $cardLink; ?>" class="anime-card">
    <div class="anime-card-image">
        <img src="<?php echo getPosterUrl($anime['poster']); ?>" 
             alt="<?php echo htmlspecialchars($anime['title']); ?>"
             loading="lazy">
        
        <!-- Play Overlay -->
        <div class="play-overlay">
            <div class="play-icon">
                <i data-lucide="play"></i>
            </div>
        </div>
        
        <!-- Badge Container -->
        <div class="badge-container">
            <?php if(!empty($anime['status'])): ?>
            <span class="status-badge <?php echo strtolower($anime['status']); ?>">
                <i data-lucide="<?php echo $anime['status'] == 'ongoing' ? 'play-circle' : 'check-circle'; ?>"></i>
                <?php echo ucfirst($anime['status']); ?>
            </span>
            <?php endif; ?>
        </div>
        
        <!-- Hot/Feature Badge -->
        <?php if($anime['is_hot']): ?>
        <div class="feature-badge">
            <img src="assets/hot.gif" alt="HOT" class="badge-gif">
        </div>
        <?php endif; ?>
        
        <!-- Episode Badge -->
        <?php 
        $epStmt = $pdo->prepare("SELECT episode_number FROM episodes WHERE anime_id = ? ORDER BY episode_number DESC LIMIT 1");
        $epStmt->execute([$anime['id']]);
        $latestEp = $epStmt->fetch();
        if($latestEp): 
        ?>
        <div class="episode-badge">
            EP <?php echo $latestEp['episode_number']; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="anime-card-info">
        <h3 class="anime-card-title"><?php echo htmlspecialchars($anime['title']); ?></h3>
    </div>
</a>
<?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-results">
            <i data-lucide="inbox"></i>
            <h3>No Anime Found</h3>
            <p>We couldn't find any anime in the <?php echo htmlspecialchars($genre); ?> genre.</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</main>

<?php require_once 'footer.php'; ?>