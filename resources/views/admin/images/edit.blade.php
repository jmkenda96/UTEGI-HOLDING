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

    /* Alert Styling */
    .alert-failure {
        background-color: #fef2f2;
        border-left: 4px solid var(--error-red);
        color: var(--error-red);
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    /* Back Button */
    .btn-back {
        background: transparent;
        border: 1px solid var(--border-color);
        color: #64748b;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        margin-bottom: 1.5rem;
        transition: all 0.2s;
    }
    .btn-back:hover {
        background: white;
        color: var(--primary-blue);
        border-color: var(--primary-blue);
    }

    /* Card & Form */
    .edit-card {
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
    }

    .edit-card h2 {
        color: var(--primary-blue);
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    /* Custom File Input */
    .file-input-wrapper {
        position: relative;
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        background: var(--bg-light);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .file-input-wrapper:hover {
        border-color: var(--brand-orange);
        background: #fffdfa;
    }

    .file-input-wrapper input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }

    .upload-icon {
        font-size: 2rem;
        color: var(--brand-orange);
        margin-bottom: 0.5rem;
    }

    /* Submit Button */
    .btn-submit {
        width: 100%;
        background-color: var(--brand-orange);
        color: white;
        border: none;
        padding: 0.85rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        margin-top: 2rem;
        transition: all 0.2s;
        box-shadow: 0 4px 6px -1px rgba(245, 149, 27, 0.3);
    }

    .btn-submit:hover {
        background-color: #e08616;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(245, 149, 27, 0.4);
    }
</style>

<div class="form-container">

    @if(session('failure'))
        <div class="alert-failure shadow-sm">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('failure') }}
        </div>
    @endif

    <button class="btn-back" onclick="window.location.href='{{ route('admin.dashboard') }}'">
        <i class="fas fa-arrow-left me-1"></i> Dashboard
    </button>

    <div class="edit-card">
        <h2>Update Image</h2>
        <p class="text-muted mb-4">Choose a new file to replace the existing gallery asset.</p>

        <form method="POST" action="{{ route('images.update', $image->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label" for="image">Upload New Asset</label>
                <div class="file-input-wrapper">
                    <div class="upload-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <div class="upload-text">
                        <span class="fw-bold">Click to upload</span> or drag and drop
                        <p class="small text-muted mb-0">PNG, JPG or WebP (Max. 2MB)</p>
                    </div>
                    <input type="file" name="image" id="image">
                </div>
            </div>

            <button type="submit" class="btn btn-submit">
                Update Gallery Item
            </button>
        </form>
    </div>
</div>
