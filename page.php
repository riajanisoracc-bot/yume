<?php
require_once 'config.php';

// Pagination settings
$itemsPerPage = 15;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $itemsPerPage;

// Get total count
$totalCount = $pdo->query("SELECT COUNT(*) FROM anime")->fetchColumn();
$totalPages = ceil($totalCount / $itemsPerPage);

// Get anime with pagination
$stmt = $pdo->prepare("SELECT * FROM anime ORDER BY update_date DESC LIMIT ? OFFSET ?");
$stmt->execute([$itemsPerPage, $offset]);
$animeList = $stmt->fetchAll();

// Helper function to get latest episode number
function getLatestEpisodeNumber($pdo, $anime_id) {
    $stmt = $pdo->prepare("SELECT MAX(episode_number) FROM episodes WHERE anime_id = ?");
    $stmt->execute([$anime_id]);
    return $stmt->fetchColumn();
}

// Helper function to get latest episode slug
function getLatestEpisodeSlug($pdo, $anime_id) {
    $stmt = $pdo->prepare("SELECT slug FROM episodes WHERE anime_id = ? ORDER BY episode_number DESC LIMIT 1");
    $stmt->execute([$anime_id]);
    $result = $stmt->fetchColumn();
    return $result ? $result : null;
}

$page_title = 'All Anime - Yumestream';
require_once 'header.php';
?>
<style>
/* Main Content Styling */
.main-content {
    min-height: 100vh;
    padding: 2rem 0;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Page Header */
.page-header {
    margin-bottom: 30px;
}

.page-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

body.dark-mode .page-header h1 {
    color: #ffffff;
}

/* Anime Grid */
.anime-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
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
    background: #f0f0f0;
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

/* Feature Badge */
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

.feature-badge i {
    display: none;
}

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

/* Pagination Styles */
.pagination-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin: 40px 0 60px;
    flex-wrap: wrap;
    padding: 0 20px;
}

.pagination-btn {
    padding: 10px 20px;
    background: transparent;
    border: 1px solid #e5e7eb;
    color: #374151;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    white-space: nowrap;
    cursor: pointer;
}

.pagination-btn:hover:not(.disabled):not(.active) {
    background: #f3f4f6;
    border-color: #d1d5db;
    transform: translateY(-2px);
}

.pagination-btn.active {
    background: #f97316;
    color: white;
    border-color: #f97316;
    font-weight: 700;
    cursor: default;
}

.pagination-btn.disabled {
    opacity: 0.4;
    cursor: not-allowed;
    pointer-events: none;
}

/* Dark mode pagination */
body.dark-mode .pagination-btn {
    border-color: #374151;
    color: #e5e7eb;
}

body.dark-mode .pagination-btn:hover:not(.disabled):not(.active) {
    background: #374151;
    border-color: #4b5563;
}

body.dark-mode .pagination-btn.active {
    background: #f97316;
    color: white;
    border-color: #f97316;
}

/* Responsive Design */
@media (max-width: 480px) {
    .anime-card-title {
        font-size: 15px;
    }
    
    .pagination-btn {
        padding: 8px 12px;
        font-size: 13px;
    }
    
    .pagination-container {
        gap: 6px;
    }
    
    .page-header h1 {
        font-size: 24px;
    }
}
</style>

<main class="main-content">
    <div class="container">
        
        <div class="page-header">
            <h1>
                <i data-lucide="grid-3x3" style="width:24px;height:24px;"></i>
                All Anime
            </h1>
        </div>

        <div class="anime-grid">
            <?php foreach($animeList as $anime): ?>
                <?php 
                $latestEpisode = getLatestEpisodeNumber($pdo, $anime['id']);
                $latestEpisodeSlug = getLatestEpisodeSlug($pdo, $anime['id']);
                $cardLink = $latestEpisodeSlug ? "https://yumestream.in/watch.php?slug=" . $latestEpisodeSlug : "https://yumestream.in/anime.php?slug=" . $anime['slug'];
                ?>
                <a href="<?php echo $cardLink; ?>" class="anime-card">
                    <div class="anime-card-image">
                        <img src="<?php echo getPosterUrl($anime['poster']); ?>" 
                             alt="<?php echo htmlspecialchars($anime['title']); ?>"
                             loading="lazy"
                             onerror="this.src='uploads/default.jpg'">
                        
                        <div class="play-overlay">
                            <div class="play-icon">
                                <i data-lucide="play"></i>
                            </div>
                        </div>
                        
                        <div class="badge-container">
                            <span class="status-badge <?php echo $anime['status']; ?>">
                                <i data-lucide="<?php echo $anime['status'] === 'ongoing' ? 'loader' : 'check-circle'; ?>"></i>
                                <?php echo ucfirst($anime['status']); ?>
                            </span>
                        </div>
                        
                        <?php if($anime['is_hot']): ?>
                            <span class="feature-badge hot">
                                <img src="/assets/hot.gif" alt="Hot" class="badge-gif">
                            </span>
                        <?php elseif($anime['is_new']): ?>
                            <span class="feature-badge new">
                                <i data-lucide="bolt" class="badge-icon"></i>
                            </span>
                        <?php endif; ?>
                        
                        <?php if($latestEpisode): ?>
                            <span class="episode-badge">
                                Ep <?php echo $latestEpisode; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="anime-card-info">
                        <div class="anime-card-title"><?php echo htmlspecialchars($anime['title']); ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if($totalPages > 1): ?>
        <div class="pagination-container">
            <!-- First Page -->
            <a href="?page=1" class="pagination-btn <?php echo $currentPage == 1 ? 'disabled' : ''; ?>">
                front page
            </a>
            
            <!-- Previous Page -->
            <a href="?page=<?php echo max(1, $currentPage - 1); ?>" class="pagination-btn <?php echo $currentPage == 1 ? 'disabled' : ''; ?>">
                Previous Page
            </a>
            
            <!-- Current Page Number -->
            <span class="pagination-btn active">
                <?php echo $currentPage; ?>/<?php echo $totalPages; ?>
            </span>
            
            <!-- Next Page -->
            <a href="?page=<?php echo min($totalPages, $currentPage + 1); ?>" class="pagination-btn <?php echo $currentPage == $totalPages ? 'disabled' : ''; ?>">
                Next page
            </a>
            
            <!-- Last Page -->
            <a href="?page=<?php echo $totalPages; ?>" class="pagination-btn <?php echo $currentPage == $totalPages ? 'disabled' : ''; ?>">
                Last page
            </a>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>