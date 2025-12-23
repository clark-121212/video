<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTube Full Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-dark sticky-top shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-play-btn-fill"></i> MyTube</a>
        <form class="d-flex w-50" id="searchForm">
            <input class="form-control me-2" type="search" id="searchInput" placeholder="Search videos...">
            <button class="btn btn-outline-light" type="submit">Search</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Select a Video to View</h5>
            <form id="uploadForm">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" id="title" class="form-control" placeholder="Video Title" required>
                    </div>
                    <div class="col-md-5">
                        <input type="file" id="videoFile" class="form-control" accept="video/*" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-danger w-100">Add to Library</button>
                    </div>
                </div>
            </form>
            
            <div id="progress-wrapper" class="mt-3">
                <div class="progress" style="height: 25px;">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;">0%</div>
                </div>
                <small id="status" class="text-muted"></small>
            </div>
        </div>
    </div>

    <div class="row" id="videoContainer">
        <?php
        $videos = json_decode(file_get_contents('videos.json'), true) ?? [];
        $search = isset($_GET['search']) ? strtolower($_GET['search']) : '';
        $filtered = array_filter($videos, function($v) use ($search) {
            return strpos(strtolower($v['title']), $search) !== false;
        });
        
        if(empty($filtered)) {
            echo "<div class='text-center py-5'><h3>No videos found.</h3></div>";
        } else {
            foreach($filtered as $video) { ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm video-card">
                        <div class="ratio ratio-16x9">
                            <video controls class="rounded-top">
                                <source src="uploads/<?php echo $video['url']; ?>" type="video/mp4">
                            </video>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title fw-bold text-truncate"><?php echo $video['title']; ?></h6>
                            <a href="uploads/<?php echo $video['url']; ?>" download class="btn btn-sm btn-outline-secondary mt-auto">
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            <?php } 
        } ?>
    </div>
</div>

<script src="script.js"></script>

</body>
</html>