@if (session('success'))
    <div class="position-relative" style="z-index: 1000">
        <div class="position-fixed bottom-0 end-0">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
@endif
