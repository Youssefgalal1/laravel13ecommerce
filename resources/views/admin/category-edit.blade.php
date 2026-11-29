<x-admin-layout> 
         <!-- Main Content Start -->

            <main class="flex-1 overflow-y-auto p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Update the category</h1>
                    <a href="{{ route('admin.categories') }}" class="border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i> Back to categories
                    </a>
                </div>
                <div class="max-w-3xl mx-auto">
                    <form action="{{ route('admin.category.update' , $category->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-6">
                        @method('PUT')
                        @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                                <input type="text" id="name" name="name" value="{{ $category->name }}" placeholder="e.g. Electronics" class="w-full border px-4 py-2 rounded-lg outline-none focus:ring-1 focus:ring-primary">
                                @error('name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Category Slug</label>
                                <input type="text" id="slug" name="slug" value="{{ $category->slug }}" placeholder="electronics" class="w-full border px-4 py-2 rounded-lg bg-gray-50 outline-none">
                                @error('slug')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        {{-- parent category --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="parent_id">parent category</label>
                            <select id="parent_id" name="parent_id" class="w-full border px-4 py-2 rounded-lg outline-none focus:ring-1 focus:ring-primary">
                                <option>-- select parent category --</option>
                                @foreach ($parentCategories as $parentCategory)
                                <option value="{{ $parentCategory->id }}" {{ $category->parent_id == $parentCategory->id ? 'selected' : '' }}>{{ $parentCategory->name }}</option>    
                                @endforeach
                            </select>
                            @error('parent_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col md:flex-row gap-8 items-start pt-4">
                            @if($category->image)
                                <div class="w-full md:w-1/3">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                                    <div class="h-40 w-full border rounded-lg bg-white flex items-center justify-center p-4">
                                        <img src="{{ asset('uploads/categories/thumbnails') }}/{{ $category->image }}" class="max-h-full max-w-full object-contain" alt="{{ $category->name }}">
                                    </div>
                                </div>
                            @endif   
                                <div class="w-full md:w-2/3">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Change Category Image</label>
                                    
                                    <div class="relative w-full h-40">
                                        <label for="category-image" class="relative flex flex-col items-center justify-center w-full h-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition overflow-hidden">
                                            
                                            <div id="upload-content" class="text-center z-10">
                                                <i class="fa-solid fa-image text-3xl text-gray-300 mb-2"></i>
                                                <p class="text-sm text-gray-500">Upload new image</p>
                                            </div>

                                            <img id="image-preview" class="hidden absolute inset-0 w-full h-full object-contain p-2 z-20 bg-white" src="" alt="New Image Preview">

                                            <input type="file" id="category-image" name="image" class="hidden" accept="image/png, image/jpeg, image/jpg, image/webp" />
                                        </label>

                                        <button type="button" id="remove-logo-btn" class="hidden absolute top-2 right-2 z-30 bg-white text-red-500 hover:text-white hover:bg-red-500 rounded-full w-8 h-8 flex items-center justify-center shadow-md border border-gray-200 transition-colors focus:outline-none" title="Remove new image">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="status" name="status" class="w-4 h-4 text-primary rounded border-gray-300 focus:ring-primary" value="1" {{ $category->status ? 'checked' : "" }}>
                            <label for="status" class="text-sm text-gray-700">Set as Active Category</label>
                            @error('status')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3 pt-4 border-t">
                            <a href="{{ route('admin.categories') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition text-sm">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-600 transition text-sm font-medium shadow-sm">Update Category</button>
                        </div>
                    </form>
                </div>
            </main>

            <!-- Main Content End -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    
                    // ==========================================
                    // 1. CATEGORY IMAGE PREVIEW & REMOVE LOGIC
                    // ==========================================
                    const imageInput = document.getElementById('category-image');
                    const uploadContent = document.getElementById('upload-content');
                    const imagePreview = document.getElementById('image-preview');
                    const removeBtn = document.getElementById('remove-image-btn');

                    if (imageInput) {
                        // Handle file selection
                        imageInput.addEventListener('change', function(event) {
                            const file = event.target.files[0];

                            if (file && file.type.startsWith('image/')) {
                                // Show preview
                                imagePreview.src = URL.createObjectURL(file);
                                uploadContent.classList.add('hidden');
                                imagePreview.classList.remove('hidden');
                                removeBtn.classList.remove('hidden');
                            } else {
                                // Invalid file or canceled
                                resetImageState();
                            }
                        });
                    }

                    if (removeBtn) {
                        // Handle remove button click
                        removeBtn.addEventListener('click', function(event) {
                            event.preventDefault(); // Prevent accidental form submission
                            resetImageState();
                        });
                    }

                    // Helper function to reset the new logo upload UI
                    function resetImageState() {
                        imageInput.value = ''; // Clear the actual file input
                        imagePreview.src = '';
                        
                        // Toggle visibility classes back to default
                        uploadContent.classList.remove('hidden');
                        imagePreview.classList.add('hidden');
                        removeBtn.classList.add('hidden');
                    }


                    // ==========================================
                    // 2. AUTO-SLUG GENERATOR LOGIC
                    // ==========================================
                    const categoryNameInput = document.getElementById('name');
                    const categorySlugInput = document.getElementById('slug');

                    if (categoryNameInput && categorySlugInput) {
                        categoryNameInput.addEventListener('input', function() {
                            const name = this.value;
                            
                            // Generate the slug
                            const slug = name.toLowerCase()
                                .trim()                               // Remove whitespace from both ends
                                .replace(/[^a-z0-9 -]/g, '')          // Remove invalid characters
                                .replace(/\s+/g, '-')                 // Replace spaces with hyphens
                                .replace(/-+/g, '-');                 // Replace multiple hyphens with a single one
                                
                            categorySlugInput.value = slug;
                        });
                    }

                });
            </script>
        </x-admin-layout>