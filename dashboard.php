<?php 
// dashboard.php


include 'functions.php'; 

// CRITICAL SECURITY CHECK: Redirect if the user is NOT logged in.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include 'header.php'; 
?>

<div class="container">
    <div class="header">
        <h2>File Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</p>
        <button id="logout-btn">Logout</button>
    </div>

    <h3>Upload File</h3>
    <form id="upload-form" enctype="multipart/form-data">
        <label for="fileToUpload">Select File (Max 5MB):</label>
        <input type="file" name="fileToUpload" id="fileToUpload" required>
        <button type="submit">Upload File</button>
    </form>
    
    <div id="upload-message" class="msg" style="display: none;"></div>
    
    <div class="progress-bar" id="progressBar" style="display: none;">
        <div class="progress-bar-fill" id="progressBarFill">0%</div>
    </div>

    <hr>

    <h3>Your Files</h3>
    <div id="file-list-container">
        <table id="file-list">
            <thead>
                <tr><th>File Name</th><th>Size</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fileListBody = document.querySelector('#file-list tbody');
        const uploadForm = document.getElementById('upload-form');
        const uploadMessage = document.getElementById('upload-message');
        const progressBar = document.getElementById('progressBar');
        const progressBarFill = document.getElementById('progressBarFill');
        const logoutBtn = document.getElementById('logout-btn');

        // --- Utility Functions ---
        function showMessage(msg, type) {
            uploadMessage.textContent = msg;
            uploadMessage.className = 'msg ' + type;
            uploadMessage.style.display = 'block';
            setTimeout(() => uploadMessage.style.display = 'none', 5000);
        }
        
        // --- 1. Fetch File List (AJAX) ---
        function fetchFileList() {
            fileListBody.innerHTML = '<tr><td colspan="4">Loading files...</td></tr>';
            fetch('api.php?action=list_files')
                .then(response => response.json())
                .then(files => {
                    fileListBody.innerHTML = '';
                    if (files.length === 0) {
                        fileListBody.innerHTML = '<tr><td colspan="4">No files uploaded yet.</td></tr>';
                        return;
                    }

                    files.forEach(file => {
                        const row = fileListBody.insertRow();
                        row.insertCell().textContent = file.name;
                        row.insertCell().textContent = file.size;
                        row.insertCell().textContent = file.date;
                        
                        const actionCell = row.insertCell();
                        
                        // Download Link (Requires download_file in api.php and functions.php)
                        const downloadLink = `api.php?action=download_file&file=${encodeURIComponent(file.name)}`;
                        
                        // Remove Button (Requires remove_file in api.php and functions.php)
                        const removeButton = `<button data-filename="${file.name}" class="small-btn remove-btn" style="background-color: #dc3545;">Remove</button>`;
                        
                        actionCell.innerHTML = `
                            <a href="${downloadLink}" class="small-btn download-link">Download</a>
                            ${removeButton}
                        `;
                    });
                })
                .catch(error => {
                    console.error('Error fetching file list:', error);
                    fileListBody.innerHTML = '<tr><td colspan="4" class="msg error">Failed to load files.</td></tr>';
                });
        }

        // --- 2. AJAX File Upload ---
        uploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const fileInput = document.getElementById('fileToUpload');
            const file = fileInput.files[0];
            
            if (fileInput.files.length === 0) {
                showMessage('Please select a file to upload.', 'error');
                return;
            }
            if (file.size > 5242880) { // 5MB in bytes
                showMessage('File size must not exceed 5MB.', 'error');
                return;
            }

            const formData = new FormData(this);
            
            uploadMessage.style.display = 'none';
            progressBar.style.display = 'block';
            progressBarFill.style.width = '0%';
            progressBarFill.textContent = '0%';

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'api.php?action=upload_file', true);

            // Progress Bar
            xhr.upload.onprogress = function(event) {
                if (event.lengthComputable) {
                    const percent = Math.round((event.loaded / event.total) * 100);
                    progressBarFill.style.width = percent + '%';
                    progressBarFill.textContent = percent + '%';
                }
            };

            // Request Completion
            xhr.onload = function() {
                progressBar.style.display = 'none';
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (xhr.status === 200 && response.success) {
                        showMessage(response.message, 'success');
                        fileInput.value = ''; // Clear file input
                        fetchFileList(); // Refresh the list
                    } else {
                        showMessage(response.message || 'Upload failed due to a server error.', 'error');
                    }
                } catch (e) {
                     showMessage('Error processing server response.', 'error');
                }
            };

            xhr.onerror = function() {
                progressBar.style.display = 'none';
                showMessage('Network error or server unreachable.', 'error');
            };

            xhr.send(formData);
        });
        
        // --- 3. File Removal (AJAX) ---
        function removeFile(filename) {
            if (!confirm(`Are you sure you want to permanently remove the file: ${filename}?`)) {
                return;
            }

            const formData = new FormData();
            formData.append('file', filename); 

            fetch('api.php?action=remove_file', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    fetchFileList(); 
                } else {
                    showMessage(data.message || 'File removal failed.', 'error');
                }
            })
            .catch(error => {
                console.error('Removal error:', error);
                showMessage('Network error during file removal.', 'error');
            });
        }

        // --- 4. Logout (AJAX) ---
        logoutBtn.addEventListener('click', () => {
             fetch('api.php?action=logout')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php'; 
                    } else {
                        alert('Logout failed on the server.');
                    }
                })
                .catch(error => {
                    console.error('Logout error:', error);
                    alert('Could not connect to the server for logout.');
                });
        });

        // --- Event Delegation for Removal Buttons ---
        fileListBody.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-btn')) {
                const filename = e.target.getAttribute('data-filename');
                if (filename) {
                    removeFile(filename);
                }
            }
        });

        // Initial load of files when the dashboard loads
        fetchFileList();
    });
</script>

<?php include 'footer.php'; ?>