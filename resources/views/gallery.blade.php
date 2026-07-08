@extends('layouts.app')

@section('content')

    <style>
        :root {
            --primary-blue: #091c3d;
            --primary-orange: #f5951b;
            --card-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }

        .horizontal-gallery {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 2rem;
            padding: 20px 10px 40px 10px;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: var(--primary-orange) transparent;
        }

        .horizontal-gallery::-webkit-scrollbar { height: 6px; }
        .horizontal-gallery::-webkit-scrollbar-thumb {
            background: var(--primary-orange);
            border-radius: 10px;
        }

        .gallery-card {
            flex: 0 0 auto;
            width: 320px;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--card-shadow);
        }

        .gallery-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(9, 28, 61, 0.15);
        }

        .img-container {
            position: relative;
            height: 220px;
            overflow: hidden;
            cursor: zoom-in;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .gallery-card:hover .img-container img {
            transform: scale(1.1);
        }

        .img-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(9, 28, 61, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .img-container:hover .img-overlay {
            opacity: 1;
        }

        .overlay-icon {
            color: white;
            font-size: 2rem;
            transform: scale(0.5);
            transition: transform 0.3s ease;
        }

        .img-container:hover .overlay-icon {
            transform: scale(1);
        }

        .card-content {
            padding: 1.25rem;
        }

        .card-content h6 {
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .view-btn {
            background-color: var(--primary-orange);
            color: white;
            border: none;
            font-weight: 600;
            padding: 0.6rem;
            border-radius: 8px;
            transition: 0.2s;
        }

        .view-btn:hover {
            background-color: #e08616;
            color: white;
            box-shadow: 0 4px 12px rgba(245, 149, 27, 0.3);
        }

        .modal-content {
            background: transparent;
            border: none;
        }

        #modalImage {
            border: 5px solid white;
            background: white;
        }

        /* Custom Pagination Styling */
        .pagination-wrapper {
            margin-top: 3rem;
            display: flex;
            justify-content: center;
        }

        .pagination { gap: 5px; }
        .page-link {
            border: none;
            color: var(--primary-blue);
            border-radius: 8px !important;
            margin: 0 2px;
            font-weight: 600;
        }
        .page-item.active .page-link {
            background-color: var(--primary-orange) !important;
            color: white !important;
        }
        .page-link:hover {
            background-color: var(--primary-blue);
            color: white;
        }
    </style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 style="color: var(--primary-blue); font-weight: 800;">Gallery Assets</h2>
        <div style="width: 60px; height: 4px; background: var(--primary-orange); margin: 10px auto; border-radius: 2px;"></div>
    </div>

    <div class="horizontal-gallery">
        @foreach($images as $image)
        <div class="gallery-card">
            <div class="img-container" onclick="openModal('{{ asset('storage/' . $image->image) }}')">
                <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title }}">
                <div class="img-overlay">
                    <i class="fas fa-expand overlay-icon"></i>
                </div>
            </div>

            <div class="card-content">
                <button class="btn btn-sm view-btn w-100" onclick="openModal('{{ asset('storage/' . $image->image) }}')">
                    <i class="fas fa-eye me-2"></i>Full Preview
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination-wrapper">
        {{ $images->links('pagination::bootstrap-5') }}
    </div>
</div>

<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0 position-relative text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" style="z-index: 10;"></button>
                <img src="" id="modalImage" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function openModal(src) {
            const modalImg = document.getElementById('modalImage');
            modalImg.src = src;
            const myModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            myModal.show();
        }
    </script>
@endpush

@endsection
