document.getElementById('uploadForm').onsubmit = function(e) {
    e.preventDefault();
    
    let file = document.getElementById('videoFile').files[0];
    let title = document.getElementById('title').value;
    let formData = new FormData();
    formData.append('video_file', file);
    formData.append('title', title);
    formData.append('submit', '1');

    let xhr = new XMLHttpRequest();
    document.getElementById('progress-wrapper').style.display = 'block';

    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            let percent = Math.round((e.loaded / e.total) * 100);
            document.getElementById('progressBar').style.width = percent + '%';
            document.getElementById('progressBar').innerHTML = percent + '%';
            document.getElementById('status').innerHTML = "Uploading " + (e.loaded / 1048576).toFixed(2) + " MB...";
        }
    });

    xhr.onload = function() {
        if (xhr.status === 200) {
            alert("Upload Complete!");
            window.location.reload();
        } else {
            alert("Error: " + xhr.responseText);
        }
    };

    xhr.open('POST', 'upload.php', true);
    xhr.send(formData);
};