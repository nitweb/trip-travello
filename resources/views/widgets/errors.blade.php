@if (session('error'))
    <div class="alert alert-danger alert-dismissible show fade">

        <div class="alert-body">

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            {{ session('error') }}

        </div>

    </div>
@endif



@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
