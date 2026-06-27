
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Teletalk Photo Resizer - 300x300 Pixel with Manual Crop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        a {
            text-decoration: none; 
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .content {
            padding: 30px;
        }
        
        .info-box {
            background: #f0f9ff;
            border-left: 4px solid #1e3c72;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 8px;
        }
        
        .info-box h3 {
            color: #1e3c72;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .info-box ul {
            list-style: none;
            padding-left: 0;
        }
        
        .info-box li {
            padding: 5px 0;
            font-size: 14px;
            color: #555;
        }
        
        .info-box li:before {
            content: "✓ ";
            color: #1e3c72;
            font-weight: bold;
        }
        
        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            margin-bottom: 20px;
        }
        
        .upload-area:hover {
            border-color: #1e3c72;
            background: #faf5ff;
        }
        
        .upload-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        .upload-area input {
            display: none;
        }
        
        .upload-label {
            display: inline-block;
            background: #1e3c72;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
            font-size: 14px;
        }
        
        .upload-label:hover {
            background: #2a5298;
        }
        
        .file-name {
            margin-top: 10px;
            font-size: 12px;
            color: #666;
        }
        
        .crop-section {
            display: none;
            margin-top: 30px;
        }
        
        .crop-section.active {
            display: block;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .image-container {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .preview-img {
            max-width: 100%;
            max-height: 500px;
            display: block;
            margin: 0 auto;
        }
        
        .crop-controls {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .aspect-ratio-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .aspect-btn {
            background: #e2e8f0;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .aspect-btn.active {
            background: #1e3c72;
            color: white;
        }
        
        .aspect-btn:hover {
            background: #cbd5e0;
        }
        
        button {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            margin-right: 10px;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: #11998e;
        }
        
        .btn-secondary:hover {
            background: #0d7a6e;
        }
        
        .btn-reset {
            background: #ed8936;
        }
        
        .result-area {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
            display: none;
        }
        
        .result-area.active {
            display: block;
        }
        
        .preview-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }
        
        .preview-box img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background: white;
        }
        
        .info-text {
            font-size: 12px;
            color: #666;
            margin: 15px 0;
        }
        
        .download-btn {
            display: inline-block;
            background: #11998e;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 25px;
            margin-top: 10px;
            transition: background 0.3s;
            font-weight: bold;
        }
        
        .download-btn:hover {
            background: #0d7a6e;
        }
        
        .error-message {
            background: #fed7d7;
            color: #c53030;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
            text-align: center;
        }
        
        .success-message {
            background: #c6f6d5;
            color: #22543d;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 22px;
            }
            
            .button-group button {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-card">
            <div class="header">
                <a href=""><h1>📸 <font color="white">Teletalk Photo Resizer</font></h1></a>
                <p>Manual crop & resize for perfect photo - 300x300 Pixel</p>
            </div>

<br>
<center><a href="/photo-convert/signature.php"> <b>Signature Resize</b></a></center>

            
            <div class="content">
                <div class="info-box">
                    <h3>📋 Requirements:</h3>
                    <ul>
                        <li>Final size: 300 x 300 pixels</li>
                        <li>File size: Under 100KB</li>
                        <li>Format: JPG/JPEG/PNG/WEBP</li>
                        <li>Select specific area to keep</li>
                        <li>Perfect for Teletalk & Govt. Jobs</li>
                    </ul>
                </div>
                
                                
                                
                <form method="POST" enctype="multipart/form-data" id="uploadForm">
                    <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                        <div class="upload-icon">📷</div>
                        <div>Click or drag & drop your photo image</div>
                        <label class="upload-label">Choose File</label>
                        <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                        <div class="file-name" id="fileName"></div>
                    </div>
                    
                    <div class="crop-section" id="cropSection">
                        <div class="image-container">
                            <h3 style="margin-bottom: 15px;">✂️ Select the area to keep (1:1 Ratio Recommended)</h3>
                            <img id="cropImage" class="preview-img" alt="Image to crop">
                        </div>
                        
                        <div class="crop-controls">
                            <div class="aspect-ratio-buttons">
                                <button type="button" class="aspect-btn active" data-aspect="free">Free Form</button>
                                <button type="button" class="aspect-btn" data-aspect="1/1">1:1 (Square - 300x300)</button>
                                <button type="button" class="aspect-btn" data-aspect="4/3">4:3</button>
                                <button type="button" class="aspect-btn" data-aspect="16/9">16:9</button>
                                <button type="button" class="aspect-btn" data-aspect="3/4">3:4</button>
                            </div>
                            
                            <div class="button-group">
                                <button type="button" id="resetCropBtn" class="btn-reset">Reset Selection</button>
                                <button type="button" id="applyCropBtn" class="btn-secondary">✓ Apply & Convert</button>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="crop_x" id="crop_x" value="0">
                    <input type="hidden" name="crop_y" id="crop_y" value="0">
                    <input type="hidden" name="crop_w" id="crop_w" value="0">
                    <input type="hidden" name="crop_h" id="crop_h" value="0">
                </form>
                
                            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script>
        let cropper = null;
        let currentImage = null;
        
        // Display selected file name
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('fileName').textContent = 'Selected: ' + file.name;
                
                // Read and display image for cropping
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.getElementById('cropImage');
                    img.src = event.target.result;
                    
                    // Show crop section
                    const cropSection = document.getElementById('cropSection');
                    cropSection.classList.add('active');
                    
                    // Initialize cropper if not exists
                    if (cropper) {
                        cropper.destroy();
                    }
                    
                    // Wait for image to load
                    img.onload = function() {
                        cropper = new Cropper(img, {
                            viewMode: 2,
                            dragMode: 'crop',
                            aspectRatio: 1, // Default to 1:1 for square output
                            autoCropArea: 0.8,
                            restore: false,
                            guides: true,
                            center: true,
                            highlight: false,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: false,
                            ready: function() {
                                // Set default crop box to square
                                const containerData = cropper.getContainerData();
                                const minSize = Math.min(containerData.width, containerData.height);
                                const cropBoxData = {
                                    width: minSize * 0.7,
                                    height: minSize * 0.7
                                };
                                cropper.setCropBoxData(cropBoxData);
                            }
                        });
                        
                        currentImage = img;
                    };
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Aspect ratio buttons
        document.querySelectorAll('.aspect-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active state
                document.querySelectorAll('.aspect-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const aspect = this.getAttribute('data-aspect');
                if (aspect === 'free') {
                    cropper.setAspectRatio(NaN);
                } else if (aspect === '1/1') {
                    cropper.setAspectRatio(1);
                } else {
                    const ratio = eval(aspect);
                    cropper.setAspectRatio(ratio);
                }
            });
        });
        
        // Reset crop button
        document.getElementById('resetCropBtn').addEventListener('click', function() {
            if (cropper) {
                cropper.reset();
                cropper.clear();
                // Re-enable crop box with square ratio
                setTimeout(() => {
                    const containerData = cropper.getContainerData();
                    const minSize = Math.min(containerData.width, containerData.height);
                    const cropBoxData = {
                        width: minSize * 0.7,
                        height: minSize * 0.7
                    };
                    cropper.setCropBoxData(cropBoxData);
                }, 100);
            }
        });
        
        // Apply crop and submit form
        document.getElementById('applyCropBtn').addEventListener('click', function() {
            if (cropper) {
                const cropData = cropper.getData();
                
                // Set hidden input values
                document.getElementById('crop_x').value = Math.round(cropData.x);
                document.getElementById('crop_y').value = Math.round(cropData.y);
                document.getElementById('crop_w').value = Math.round(cropData.width);
                document.getElementById('crop_h').value = Math.round(cropData.height);
                
                // Submit the form
                document.getElementById('uploadForm').submit();
            }
        });
        
        // Drag and drop functionality
        const uploadArea = document.querySelector('.upload-area');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight(e) {
            uploadArea.style.borderColor = '#1e3c72';
            uploadArea.style.background = '#faf5ff';
        }
        
        function unhighlight(e) {
            uploadArea.style.borderColor = '#ddd';
            uploadArea.style.background = 'transparent';
        }
        
        uploadArea.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            const fileInput = document.getElementById('imageInput');
            fileInput.files = files;
            
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
    </script>
</body>
</html>