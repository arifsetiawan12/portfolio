<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - Kelola Gambar Portfolio</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .preview-image {
            transition: transform 0.3s ease;
        }
        
        .preview-image:hover {
            transform: scale(1.05);
        }
        
        .dropzone {
            border: 2px dashed #0077B6;
            transition: all 0.3s ease;
        }
        
        .dropzone.drag-over {
            background-color: rgba(0, 119, 182, 0.1);
            border-color: #023E8A;
        }
        
        .tab-button.active {
            background: linear-gradient(to right, #0077B6, #023E8A);
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-gradient-to-r from-[#0077B6] to-[#023E8A] text-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-cog text-3xl mr-4"></i>
                    <div>
                        <h1 class="text-2xl font-bold">Admin Panel</h1>
                        <p class="text-sm text-blue-100">Kelola Gambar Portfolio</p>
                    </div>
                </div>
                <a href="/" class="px-6 py-2 bg-white text-[#0077B6] rounded-lg font-semibold hover:bg-gray-100 transition-all">
                    <i class="fas fa-home mr-2"></i> Kembali ke Website
                </a>
            </div>
        </div>
    </header>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="container mx-auto px-6 mt-6">
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-2xl mr-3"></i>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="container mx-auto px-6 mt-6">
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                <p class="font-semibold">{{ session('error') }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="container mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Upload Form Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl p-6 sticky top-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-cloud-upload-alt text-[#0077B6] mr-3"></i>
                        Upload Gambar Baru
                    </h2>

                    <form action="{{ route('admin.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        
                        <!-- Image Type -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-3">Tipe Gambar *</label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="profile" class="hidden peer" required>
                                    <div class="p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#0077B6] peer-checked:bg-blue-50 hover:border-[#0077B6] transition-all">
                                        <i class="fas fa-user text-2xl text-gray-600 peer-checked:text-[#0077B6] mb-2"></i>
                                        <p class="text-sm font-semibold">Profile</p>
                                    </div>
                                </label>
                                
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="portfolio" class="hidden peer" required>
                                    <div class="p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#0077B6] peer-checked:bg-blue-50 hover:border-[#0077B6] transition-all">
                                        <i class="fas fa-briefcase text-2xl text-gray-600 peer-checked:text-[#0077B6] mb-2"></i>
                                        <p class="text-sm font-semibold">Portfolio</p>
                                    </div>
                                </label>
                                
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="gallery" class="hidden peer" required>
                                    <div class="p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#0077B6] peer-checked:bg-blue-50 hover:border-[#0077B6] transition-all">
                                        <i class="fas fa-images text-2xl text-gray-600 peer-checked:text-[#0077B6] mb-2"></i>
                                        <p class="text-sm font-semibold">Gallery</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="block text-gray-700 font-semibold mb-2">Judul</label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-[#0077B6] focus:outline-none transition-colors"
                                placeholder="Contoh: Foto Profile Utama"
                            >
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                            <textarea 
                                id="description" 
                                name="description"
                                rows="3"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-[#0077B6] focus:outline-none transition-colors resize-none"
                                placeholder="Deskripsi gambar (opsional)"
                            ></textarea>
                        </div>

                        <!-- File Upload -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Pilih Gambar *</label>
                            <div class="dropzone relative border-2 border-dashed border-[#0077B6] rounded-lg p-8 text-center bg-blue-50 cursor-pointer hover:bg-blue-100 transition-all" id="dropzone">
                                <input 
                                    type="file" 
                                    id="image" 
                                    name="image"
                                    accept="image/*"
                                    class="hidden"
                                    required
                                >
                                <i class="fas fa-cloud-upload-alt text-5xl text-[#0077B6] mb-3"></i>
                                <p class="text-gray-700 font-semibold mb-1">Klik atau Drag & Drop</p>
                                <p class="text-sm text-gray-500">PNG, JPG, GIF hingga 5MB</p>
                                
                                <!-- Preview -->
                                <div id="preview" class="mt-4 hidden">
                                    <img src="" alt="Preview" class="max-h-48 mx-auto rounded-lg shadow-lg">
                                    <p class="text-sm text-gray-600 mt-2" id="filename"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full px-6 py-4 bg-gradient-to-r from-[#0077B6] to-[#023E8A] text-white rounded-lg font-semibold hover:shadow-lg transition-all transform hover:-translate-y-1"
                        >
                            <i class="fas fa-upload mr-2"></i>
                            Upload Gambar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Gallery Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center justify-between">
                        <span>
                            <i class="fas fa-images text-[#0077B6] mr-3"></i>
                            Galeri Gambar
                        </span>
                        <span class="text-sm font-normal text-gray-500">Total: {{ $images->count() }} gambar</span>
                    </h2>

                    <!-- Tabs -->
                    <div class="flex gap-2 mb-6 overflow-x-auto">
                        <button class="tab-button active px-6 py-2 rounded-lg font-semibold transition-all whitespace-nowrap" data-tab="all">
                            Semua ({{ $images->count() }})
                        </button>
                        <button class="tab-button px-6 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition-all whitespace-nowrap" data-tab="profile">
                            Profile ({{ $images->where('type', 'profile')->count() }})
                        </button>
                        <button class="tab-button px-6 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition-all whitespace-nowrap" data-tab="portfolio">
                            Portfolio ({{ $images->where('type', 'portfolio')->count() }})
                        </button>
                        <button class="tab-button px-6 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition-all whitespace-nowrap" data-tab="gallery">
                            Gallery ({{ $images->where('type', 'gallery')->count() }})
                        </button>
                    </div>

                    <!-- Images Grid -->
                    @if($images->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($images as $image)
                        <div class="image-item bg-white border-2 border-gray-100 rounded-xl overflow-hidden hover:shadow-xl transition-all" data-type="{{ $image->type }}">
                            <!-- Image -->
                            <div class="relative h-48 bg-gray-100 overflow-hidden">
                                <img src="{{ $image->url }}" alt="{{ $image->title }}" class="w-full h-full object-cover preview-image">
                                
                                <!-- Badge -->
                                <div class="absolute top-3 left-3">
                                    <span class="px-3 py-1 bg-[#0077B6] text-white text-xs font-semibold rounded-full">
                                        {{ ucfirst($image->type) }}
                                    </span>
                                </div>

                                <!-- Status Badge -->
                                <div class="absolute top-3 right-3">
                                    @if($image->is_active)
                                    <span class="px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full">
                                        <i class="fas fa-check mr-1"></i> Aktif
                                    </span>
                                    @else
                                    <span class="px-3 py-1 bg-gray-500 text-white text-xs font-semibold rounded-full">
                                        <i class="fas fa-times mr-1"></i> Nonaktif
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Info -->
                            <div class="p-4">
                                <h3 class="font-bold text-gray-800 mb-1 truncate">{{ $image->title ?? 'Tanpa Judul' }}</h3>
                                @if($image->description)
                                <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $image->description }}</p>
                                @endif
                                <p class="text-xs text-gray-500 mb-3">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $image->created_at->diffForHumans() }}
                                </p>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <!-- Toggle Active -->
                                    <form action="{{ route('admin.toggle', $image->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full px-3 py-2 {{ $image->is_active ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} text-white rounded-lg text-sm font-semibold transition-all">
                                            <i class="fas fa-{{ $image->is_active ? 'eye-slash' : 'eye' }}"></i>
                                        </button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.delete', $image->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-semibold transition-all">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-16">
                        <i class="fas fa-image text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada gambar yang diupload</p>
                        <p class="text-gray-400 text-sm">Upload gambar pertama Anda menggunakan form di sebelah kiri</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // File Upload Preview
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('preview');
        const previewImg = preview.querySelector('img');
        const filename = document.getElementById('filename');

        dropzone.addEventListener('click', () => fileInput.click());

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('drag-over');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('drag-over');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length) {
                fileInput.files = files;
                handleFileSelect(files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    filename.textContent = file.name;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        // Tab Filtering
        const tabButtons = document.querySelectorAll('.tab-button');
        const imageItems = document.querySelectorAll('.image-item');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tab = button.dataset.tab;
                
                // Update active tab
                tabButtons.forEach(btn => {
                    btn.classList.remove('active', 'bg-gradient-to-r', 'from-[#0077B6]', 'to-[#023E8A]', 'text-white');
                    btn.classList.add('bg-gray-100', 'text-gray-700');
                });
                button.classList.add('active', 'bg-gradient-to-r', 'from-[#0077B6]', 'to-[#023E8A]', 'text-white');
                button.classList.remove('bg-gray-100', 'text-gray-700');

                // Filter images
                imageItems.forEach(item => {
                    if (tab === 'all' || item.dataset.type === tab) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Auto-hide success/error messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
