@if (session()->has('success') || session()->has('status'))
    <div class="alert alert-success alert-dismissible show fade">

        <div class="alert-body">

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            {{ session()->get('success') }}

        </div>

    </div>
@endif
