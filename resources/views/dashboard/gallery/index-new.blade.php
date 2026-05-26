@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-flex align-items-center gap-2">
                <i class="bi bi-image text-primary"></i>
                Gallery Management
            </h1>
            <p class="text-muted">Manage photos for: <strong>{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</strong></p>
        </div>
        <div class="col-auto">
            <a href="{{ route('invitations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Upload Section -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-transparent border-bottom">
            <h5 class="card-title mb-0">
                <i class="bi bi-cloud-upload text-success"></i> Upload Gallery Photos
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('gallery.store', $invitation->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="images" class="form-label">Select Multiple Images</label>
                    <div class="upload-area border-2 border-dashed rounded-3 p-5 text-center" style="cursor: pointer; transition: all 0.3s; border-color: #dee2e6;">
                        <i class="bi bi-cloud-arrow-up text-primary" style="font-size: 2.5rem;"></i>
                        <p class="mt-3 mb-2 text-muted">
                            Drag and drop your images here or <strong>click to browse</strong>
                        </p>
                        <small class="text-muted d-block mb-3">JPG, PNG, GIF • Max 2MB per image</small>
                        <input type="file" id="images" name="images[]" class="form-control d-none" accept="image/*" multiple required>
                    </div>
                    <div id="fileList" class="mt-3"></div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 rounded-2">
                    <i class="bi bi-upload"></i> Upload Photos
                </button>
            </form>
        </div>
    </div>

    <!-- Gallery Grid -->
    @if($invitation->galleries->count() > 0)
    <div class="row g-3">
        <div class="col-12 mb-3">
            <h5 class="mb-3">
                <i class="bi bi-images"></i> {{ $invitation->galleries->count() }} Photo{{ $invitation->galleries->count() !== 1 ? 's' : '' }}
            </h5>
        </div>
        @foreach($invitation->galleries as $gallery)
        <div class="col-md-4 col-sm-6">
            <div class="position-relative rounded-3 overflow-hidden gallery-item" style="height: 250px; background: #f8f9fa;">
                <img src="/uploads/{{ $gallery->image }}" alt="Gallery photo" class="w-100 h-100 object-fit-cover" loading="lazy">
                
                <!-- Overlay with delete button -->
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0); transition: all 0.3s;">
                    <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-lg rounded-circle" style="opacity: 0; transition: all 0.3s; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Delete this photo?');">
                            <i class="bi bi-trash" style="font-size: 1.5rem;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="card border-0 shadow-sm rounded-3 text-center py-5">
        <div class="card-body">
            <i class="bi bi-image" style="font-size: 3rem; opacity: 0.3;"></i>
            <h5 class="mt-3 mb-2">No Photos Yet</h5>
            <p class="text-muted">Upload your wedding photos to showcase on your invitation</p>
        </div>
    </div>
    @endif
</div>

<script>
// Drag and drop functionality
const uploadArea = document.querySelector('.upload-area');
const imageInput = document.getElementById('images');

uploadArea.addEventListener('click', () => imageInput.click());

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#667eea';
    uploadArea.style.backgroundColor = 'rgba(102, 126, 234, 0.05)';
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '#dee2e6';
    uploadArea.style.backgroundColor = 'transparent';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    imageInput.files = e.dataTransfer.files;
    updateFileList();
    uploadArea.style.borderColor = '#dee2e6';
});

imageInput.addEventListener('change', updateFileList);

function updateFileList() {
    const fileList = document.getElementById('fileList');
    fileList.innerHTML = '';

    if (imageInput.files.length > 0) {
        const list = document.createElement('div');
        list.className = 'alert alert-info rounded-2 mb-0';
        list.innerHTML = `<i class="bi bi-info-circle me-2"></i><strong>${imageInput.files.length}</strong> image(s) selected`;
        fileList.appendChild(list);
    }
}

// Gallery image delete hover effect
document.querySelectorAll('.gallery-item').forEach(item => {
    const button = item.querySelector('button');
    item.addEventListener('mouseenter', () => {
        item.querySelector('div').style.background = 'rgba(0,0,0,0.6)';
        button.style.opacity = '1';
    });
    item.addEventListener('mouseleave', () => {
        item.querySelector('div').style.background = 'rgba(0,0,0,0)';
        button.style.opacity = '0';
    });
});
</script>

<style>
.object-fit-cover {
    object-fit: cover;
}

.gallery-item {
    cursor: pointer;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-item img {
    transition: transform 0.3s ease;
}
</style>
@endsection
