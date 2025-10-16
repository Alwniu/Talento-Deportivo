@if (count($errors) > 0)

    @foreach ($errors->all() as $error)
    <div class="position-relative" style="z-index: 1000">
        <div class="position-fixed bottom-0 end-0">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $error }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
        </div>
    </div>

    
    @endforeach
@endif