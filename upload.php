<?php
set_time_limit(0); // Prevents timeout for large files

if (isset($_POST['title'])) {
    $title = htmlspecialchars($_POST['title']);
    
    // Create unique name to prevent overwriting
    $file_name = time() . "_" . $_FILES['video_file']['name'];
    $file_temp = $_FILES['video_file']['tmp_name'];
    $target_path = "uploads/" . $file_name;

    // Check if directory exists
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    if (move_uploaded_file($file_temp, $target_path)) {
        // Load existing videos
        $videos = json_decode(file_get_contents('videos.json'), true) ?? [];
        
        // Add new video
        $videos[] = ['title' => $title, 'url' => $file_name];
        
        // Save back to JSON
        file_put_contents('videos.json', json_encode($videos));
        
        echo "Success";
    } else {
        http_response_code(500);
        echo "Failed to move file. Check folder permissions.";
    }
}
?>