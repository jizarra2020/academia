<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Bunny Stream Upload (TUS)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- TUS Client -->
    <script src="https://cdn.jsdelivr.net/npm/tus-js-client@latest/dist/tus.min.js"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen p-8">
    <div class="max-w-2xl mx-auto bg-gray-800 p-6 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6 text-yellow-500">Test Bunny Stream Upload (Direct + TUS)</h1>
        <p class="mb-4 text-gray-400 text-sm">Uploads directly to Bunny Stream with progress bar. Bypasses server limits.</p>

        <!-- Success Message Container -->
        <div id="success-container" class="hidden bg-green-600 text-white p-4 rounded mb-6">
            <h3 class="font-bold mb-2">Video Uploaded Successfully!</h3>
            <p class="text-sm text-gray-200 mb-4" id="success-message"></p>
            <div class="aspect-w-16 aspect-h-9 bg-black rounded overflow-hidden relative" style="padding-bottom: 56.25%;">
                <iframe id="video-player" src="" loading="lazy" style="border:0;position:absolute;top:0;height:100%;width:100%;" allow="accelerometer;gyroscope;autoplay;encrypted-media;picture-in-picture;" allowfullscreen="true"></iframe>
            </div>
        </div>

        <!-- Error Message Container -->
        <div id="error-container" class="hidden bg-red-600 text-white p-4 rounded mb-6">
            <p id="error-message"></p>
        </div>

        <!-- Upload Form -->
        <div class="space-y-4">
            <div>
                <label class="block mb-2 font-bold">Video File (MP4)</label>
                <input type="file" id="video-file" accept="video/mp4,video/*" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-500 file:text-gray-900 hover:file:bg-yellow-400">
            </div>

            <div>
                <label class="block mb-2 font-bold">Title</label>
                <input type="text" id="video-title" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-yellow-500 outline-none" placeholder="My Test Video">
            </div>

            <!-- Progress Bar -->
            <div id="progress-container" class="hidden">
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-yellow-500">Uploading...</span>
                    <span class="text-sm font-medium text-yellow-500" id="progress-text">0%</span>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2.5">
                    <div class="bg-yellow-500 h-2.5 rounded-full" id="progress-bar" style="width: 0%"></div>
                </div>
            </div>

            <button id="upload-btn" class="w-full bg-yellow-500 text-gray-900 font-bold py-2 px-4 rounded hover:bg-yellow-400 transition">
                Start Upload
            </button>
        </div>
    </div>

    <script>
        const uploadBtn = document.getElementById('upload-btn');
        const fileInput = document.getElementById('video-file');
        const titleInput = document.getElementById('video-title');
        const progressContainer = document.getElementById('progress-container');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        const errorContainer = document.getElementById('error-container');
        const errorMessage = document.getElementById('error-message');
        const successContainer = document.getElementById('success-container');
        const successMessage = document.getElementById('success-message');
        const videoPlayer = document.getElementById('video-player');

        uploadBtn.addEventListener('click', async () => {
            const file = fileInput.files[0];
            const title = titleInput.value || 'Untitled Video';

            if (!file) {
                showError('Please select a file first.');
                return;
            }

            // Reset UI
            hideError();
            successContainer.classList.add('hidden');
            progressContainer.classList.remove('hidden');
            uploadBtn.disabled = true;
            uploadBtn.classList.add('opacity-50', 'cursor-not-allowed');

            try {
                // 1. Get Signature from our Backend
                const response = await fetch('{{ route("admin.test.stream.create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ title: title })
                });

                if (!response.ok) throw new Error('Failed to init upload');
                
                const data = await response.json();
                const { video_id, authorization_signature, expiration_time, library_id } = data;

                // 2. Start TUS Upload to Bunny
                const upload = new tus.Upload(file, {
                    endpoint: 'https://video.bunnycdn.com/tusupload',
                    retryDelays: [0, 3000, 5000, 10000, 20000],
                    headers: {
                        'AuthorizationSignature': authorization_signature,
                        'AuthorizationExpire': expiration_time,
                        'VideoId': video_id,
                        'LibraryId': '' + library_id,
                    },
                    metadata: {
                        filetype: file.type,
                        title: title,
                        collection: ''
                    },
                    onError: function(error) {
                        console.error("Failed because: " + error);
                        showError('Upload failed: ' + error);
                        resetButton();
                    },
                    onProgress: function(bytesUploaded, bytesTotal) {
                        const percentage = ((bytesUploaded / bytesTotal) * 100).toFixed(2);
                        progressBar.style.width = percentage + "%";
                        progressText.innerText = percentage + "%";
                    },
                    onSuccess: function() {
                        console.log("Download %s from %s", upload.file.name, upload.url);
                        showSuccess(video_id, library_id);
                        resetButton();
                    }
                });

                // Check if there are any previous uploads to continue.
                upload.findPreviousUploads().then(function (previousUploads) {
                    // Found one previous upload to resume.
                    if (previousUploads.length) {
                        upload.resumeFromPreviousUpload(previousUploads[0]);
                    }
                    // Start the upload
                    upload.start();
                });

            } catch (error) {
                console.error(error);
                showError(error.message);
                resetButton();
            }
        });

        function showError(msg) {
            errorContainer.classList.remove('hidden');
            errorMessage.innerText = msg;
        }

        function hideError() {
            errorContainer.classList.add('hidden');
        }

        function showSuccess(videoId, libraryId) {
            successContainer.classList.remove('hidden');
            successMessage.innerText = `Video ID: ${videoId}`;
            videoPlayer.src = `https://iframe.mediadelivery.net/embed/${libraryId}/${videoId}?autoplay=false`;
            progressContainer.classList.add('hidden');
            
            // Clean inputs
            fileInput.value = '';
            titleInput.value = '';
        }

        function resetButton() {
            uploadBtn.disabled = false;
            uploadBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    </script>
</body>
</html>
