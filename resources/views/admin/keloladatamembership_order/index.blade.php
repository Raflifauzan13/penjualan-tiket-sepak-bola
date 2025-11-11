@extends('layouts.master')

@section('content')
    <section class="content">
    <div class="container-fluid">

        <div class="card shadow-lg border-0 rounded-3 mt-4">
            <div class="card-header d-flex justify-content-between align-items-center border-0 pb-0">
                <h5 class="text-dark fw-bold mb-0">Daftar transaksi membership</h5>
                <a href="/membershiporder/create" class="btn btn-sm btn-dark">
                    <i class="fas fa-plus me-1"></i> Tambah Tiket
                </a>
            </div>

            <div class="card-body px-0 pt-3 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">nama</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">payment_method</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">payment_proof</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">order_date</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($membership_orders as $tiket)
                                <tr>
                                    <td class="ps-4">
                                        <p class="text-sm mb-0">{{ $loop->iteration }}</p>
                                    </td>

                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div>
                                                <i class="fas fa-futbol text-secondary me-2"></i>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">
                                                    {{ $tiket->user->name ?? 'N/A' }}
                                                </h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ $tiket->membership_plan->nama ?? '' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <p class="text-sm mb-0">{{ $tiket->payment_method ?? '-' }}</p>
                                    </td>

                                    <td>
                                        @if($tiket->payment_proof)
                                            <div>
                                                @php $path = public_path('image/'.$tiket->payment_proof); @endphp
                                                @if(file_exists($path))
                                                    <div class="position-relative d-inline-block preview-thumb" style="max-height:48px;">
                                                        <img src="{{ asset('image/'.$tiket->payment_proof) }}" alt="proof" class="proof-thumb img-fluid rounded" style="max-height:48px; cursor:pointer; display:block;" data-full="{{ asset('image/'.$tiket->payment_proof) }}" />
                                                        <button type="button" class="btn btn-sm btn-light preview-btn" data-full="{{ asset('image/'.$tiket->payment_proof) }}" style="position:absolute; right:0; bottom:0; transform:translate(25%,-25%); border-radius:999px; padding:4px; opacity:0; transition:opacity .12s;">
                                                            <!-- eye icon -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                                              <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/>
                                                              <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" fill="#000"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                @else
                                                    <span class="text-sm">{{ $tiket->payment_proof }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-sm">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <p class="text-sm mb-0">{{ $tiket->order_date }}</p>
                                    </td>

                                    <td class="text-center">
                                        <form action="{{ route('datamembershiporder.update', ['id' => $tiket->id]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                                <option value="pending" {{ $tiket->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $tiket->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $tiket->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@section('scripts')
<style>
/* small hover behavior for preview */
.preview-thumb:hover .preview-btn { opacity: 1; }
.image-preview-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); align-items: center; /* move content toward the right */ justify-content: flex-end; padding-right: 8%; z-index: 2000; }
.image-preview-modal.open { display: flex; }
.image-preview-modal img { max-width: 70%; max-height: 85%; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }

/* On small screens center the image so it doesn't overflow */
@media (max-width: 768px){
    .image-preview-modal { justify-content: center; padding-right: 0; }
    .image-preview-modal img { max-width: 90%; max-height: 80%; }
}
.image-preview-close { position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.9); border-radius: 999px; padding: 6px; cursor: pointer; }
</style>

<div id="imagePreviewModal" class="image-preview-modal" aria-hidden="true">
    <div class="image-preview-close" id="imagePreviewClose" title="Tutup">
        &times;
    </div>
    <img id="imagePreviewImg" src="" alt="Preview" />
</div>

<script>
    (function(){
        function openPreview(src){
            var modal = document.getElementById('imagePreviewModal');
            var img = document.getElementById('imagePreviewImg');
            img.src = src;
            modal.classList.add('open');
            modal.setAttribute('aria-hidden','false');
        }

        function closePreview(){
            var modal = document.getElementById('imagePreviewModal');
            var img = document.getElementById('imagePreviewImg');
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden','true');
            img.src = '';
        }

        document.addEventListener('click', function(e){
            var target = e.target;
            // look for elements with data-full attribute (button or image)
            while(target && target !== document){
                if(target.dataset && target.dataset.full){
                    openPreview(target.dataset.full);
                    return;
                }
                target = target.parentNode;
            }
            // close when clicking outside image inside modal
            var modal = document.getElementById('imagePreviewModal');
            if(modal && modal.classList.contains('open')){
                var img = document.getElementById('imagePreviewImg');
                if(e.target === modal || e.target.id === 'imagePreviewClose'){
                    closePreview();
                }
            }
        }, false);

        // close with Escape key
        document.addEventListener('keydown', function(e){
            if(e.key === 'Escape'){
                var modal = document.getElementById('imagePreviewModal');
                if(modal && modal.classList.contains('open')) closePreview();
            }
        });
    })();
</script>
@endsection