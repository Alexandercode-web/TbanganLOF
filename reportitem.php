<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Item | I Found</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .image-preview {
            display: none;
            max-width: 100%;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 8px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 via-yellow-50 to-green-50 min-h-screen">

    <!-- Header -->
    <header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s" alt="Logo" class="w-12 h-12 rounded-full object-cover">
            <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">UCLM LOST & FOUND</h1>
        </div>
        <nav class="flex items-center gap-6">
            <a href="home.php" class="text-gray-800 font-medium hover:text-green-600 transition-colors border-b-2 border-green-600">Home</a>
            <a href="help.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Help</a>
            <a href="history.php" class="text-gray-700 font-medium hover:text-green-600 transition-color">History</a>
            <a href="profile.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Profile</a>
            <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all">Sign Out</a>
        </nav>
    </header>

    <!-- Form Container -->
    <div class="flex items-center justify-center p-6 mt-10">
        <div class="bg-white shadow-lg rounded-2xl w-full max-w-lg p-8">
            <h1 class="text-3xl font-bold text-center mb-6">Report Lost or Found Item</h1>

            <form action="submit_report_item.php" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">

                <div class="sticky top-0 bg-white py-2 -mx-8 px-8 mb-4 shadow-md z-50">
                    <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'home.php'; ?>" 
                       class="flex items-center gap-2 text-gray-700 hover:text-green-600 font-medium transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back
                    </a>
                </div>

                <!-- Title -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1" for="title">Title / Category Name</label>
                    <input type="text" name="title" id="title" placeholder="e.g., Smartphone" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition" />
                </div>

                <!-- Description -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1" for="description">Description</label>
                    <textarea name="description" id="description" rows="3" placeholder="Provide a detailed description" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition"></textarea>
                </div>

                <!-- Status -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1" for="status">Status</label>
                    <select name="status" id="status" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <option value="">Select Status</option>
                        <option value="Lost">Lost</option>
                        <option value="Found">Found</option>
                    </select>
                </div>

                <!-- Date Lost/Found -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1" for="dateLostOrFound">Date Lost / Found</label>
                    <input type="date" name="dateLostOrFound" id="dateLostOrFound" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition" />
                </div>

                <!-- Date Reported -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1" for="dateReported">Date Reported</label>
                    <input type="date" name="dateReported" id="dateReported" value="<?php echo date('Y-m-d'); ?>" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition" />
                </div>

                <!-- Location -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1" for="location">Location</label>
                    <input type="text" name="location" id="location" placeholder="Where the item was lost/found" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition" />
                </div>

                <!-- Image Upload with Preview -->
                <div class="flex flex-col">
                    <label class="text-sm font-medium text-gray-800 mb-1">Upload Image</label>
                    <input type="file" name="itemImage" id="itemImage" accept="image/*" required
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:ring-2 focus:ring-green-500 transition">
                    <img id="imagePreview" class="image-preview" alt="Image Preview">
                    <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, PNG, GIF, WEBP (Max 5MB)</p>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="mt-4 bg-gradient-to-r from-red-500 to-orange-500 text-white font-bold py-3 px-6 rounded-2xl hover:shadow-lg transition-all">
                    Submit Report
                </button>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Auto-fill Lost/Found date with today when status is selected
        const statusSelect = document.getElementById('status');
        const dateLostOrFoundInput = document.getElementById('dateLostOrFound');

        statusSelect.addEventListener('change', () => {
            if (statusSelect.value === 'Lost' || statusSelect.value === 'Found') {
                const today = new Date().toISOString().split('T')[0];
                dateLostOrFoundInput.value = today;
            } else {
                dateLostOrFoundInput.value = '';
            }
        });

        // Image Preview
        const imageInput = document.getElementById('itemImage');
        const imagePreview = document.getElementById('imagePreview');

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB');
                    this.value = '';
                    imagePreview.style.display = 'none';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                imagePreview.style.display = 'none';
            }
        });
    </script>
</body>
</html>
