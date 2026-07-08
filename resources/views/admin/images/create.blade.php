<style>
    :root {
        --primary-blue: #091c3d;
        --brand-orange: #f5951b;
        --error-red: #ef4444;
        --border-color: #e2e8f0;
        --bg-light: #f8fafc;
    }

    body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }

    .form-container { max-width: 600px; margin: 3rem auto; padding: 0 1rem; }

    .alert-failure {
        background-color: #fef2f2;
        border-left: 4px solid var(--error-red);
        color: var(--error-red);
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .btn-back {
        background: white;
        border: 1px solid var(--border-color);
        color: #64748b;
        padding: 0.5rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        margin-bottom: 1.5rem;
        transition: all 0.2s;
        cursor: pointer;
    }
    .btn-back:hover {
        color: var(--primary-blue);
        border-color: var(--primary-blue);
        transform: translateX(-3px);
    }

    .upload-card {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
    }

    .upload-card h2 {
        color: var(--primary-blue);
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 0.75rem;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .dropzone-area {
        position: relative;
        border: 2px dashed var(--border-color);
        border-radius: 15px;
        padding: 3rem 2rem;
        text-align: center;
        background: var(--bg-light);
        transition: all 0.3s ease;
    }

    .dropzone-area:hover {
        border-color: var(--brand-orange);
        background: #fffdfa;
    }

    .dropzone-area input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }

    .upload-icon {
        font-size: 2.5rem;
        color: var(--brand-orange);
        margin-bottom: 1rem;
    }

    #preview-container {
        margin-top: 1.5rem;
        display: none;
        text-align: center;
    }

    #image-preview {
        max-width: 100%;
        max-height: 250px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border: 3px solid white;
    }

    .btn-save {
        width: 100%;
        background-color: var(--brand-orange);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        margin-top: 2rem;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(245, 149, 27, 0.2);
    }

    .btn-save:hover {
        background-color: #e08616;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(245, 149, 27, 0.3);
    }
</style>

<div class="form-container">
    @if(session('failure'))
        <div class="alert-failure shadow-sm">
             <strong>Error:</strong> {{ session('failure') }}
        </div>
    @endif

    <button class="btn-back" onclick="window.location.href='{{ route('admin.dashboard') }}'">
        ← Dashboard
    </button>

    <div class="upload-card">
        <h2>Add New Image</h2>
        <p class="text-muted mb-4">Upload a high-quality asset to the gallery.</p>

        <form method="POST" action="{{ route('images.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="image">Select Image File</label>
                <div class="dropzone-area">
                    <div class="upload-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="upload-text">
                        <span class="fw-bold text-dark">Click to browse</span> or drag and drop
                        <p class="small text-muted mb-0">JPEG, PNG, or WebP</p>
                    </div>
                    <input type="file" name="image" id="image" onchange="previewImage(event)">
                </div>
            </div>

            <div id="preview-container">
                <label class="form-label">Image Preview</label>
                <div>
                    <img id="image-preview" src="#" alt="Selected Image">
                </div>
            </div>

            <button type="submit" class="btn btn-save">
                Save to Gallery
            </button>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('image-preview');
            const container = document.getElementById('preview-container');
            output.src = reader.result;
            container.style.display = 'block';
        }
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
