<style>
    :root {
        --primary-blue: #091c3d;
        --brand-orange: #f5951b;
        --soft-bg: #f8fafc;
        --border-color: #e2e8f0;
        --text-muted: #64748b;
    }

    body { background-color: #f1f5f9; }

    /* Layout & Headers */
    .gallery-container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }

    .gallery-header h2 {
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--primary-blue);
        margin: 0;
    }

    /* Back Button Styling */
    .btn-back {
        background: white;
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s;
        margin-bottom: 1.5rem;
    }
    .btn-back:hover {
        background: var(--soft-bg);
        color: var(--primary-blue);
        border-color: var(--primary-blue);
    }

    /* Action Buttons */
    .btn-orange {
        background-color: var(--brand-orange);
        border: none;
        color: white;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 4px 6px -1px rgba(245, 149, 27, 0.2);
        transition: all 0.2s ease;
    }

    .btn-orange:hover {
        background-color: #e08616;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(245, 149, 27, 0.3);
    }

    /* Modern Table/List Hybrid */
    .custom-card {
        background: white;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .table thead th {
        background-color: white;
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 800;
        color: var(--text-muted);
        padding: 1.25rem 1.5rem;
        border-bottom: 2px solid var(--soft-bg);
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #fcfcfd;
    }

    /* Enhanced Image Preview */
    .img-wrapper {
        position: relative;
        width: 120px;
        height: 75px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .img-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    tr:hover .img-preview {
        transform: scale(1.15);
    }

    /* Action Links */
    .btn-action {
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: 0.2s;
    }

    .btn-edit {
        color: var(--primary-blue);
        background: #eef2f7;
        border: 1px solid transparent;
    }

    .btn-edit:hover {
        background: var(--primary-blue);
        color: white;
    }

    .btn-delete {
        color: #ef4444;
        background: #fef2f2;
        border: 1px solid transparent;
    }

    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }
</style>

<div class="gallery-container">
    <button class="btn-back" onclick="window.location.href='{{ route('admin.dashboard') }}'">
        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
    </button>

    <div class="d-flex justify-content-between align-items-end mb-4 gallery-header">
        <div>
            <h2>Image Gallery</h2>
            <p class="text-muted mb-0">Manage and curate your website assets</p>
        </div>
        <button class="btn btn-orange" onclick="window.location.href='{{ route('images.create') }}'">
            <i class="fas fa-plus me-2"></i> Add New Image
        </button>
    </div>

    <div class="card custom-card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Preview</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($images as $image)
                    <tr>
                        <td class="ps-4">
                            <div class="img-wrapper">
                                <img src="{{ asset('storage/'.$image->image) }}" alt="Gallery Item" class="img-preview">
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('images.edit', $image->id) }}" class="btn btn-action btn-edit">
                                    Edit
                                </a>
                                <form action="{{ route('images.destroy', $image->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-action btn-delete" onclick="return confirm('Permanently delete this image?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
