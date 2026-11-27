<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>@yield('admin_title')</title>

    {{-- CDN Links --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    {{-- General CSS Files --}}
    <link rel="stylesheet" href="{{ asset('/backend/assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/backend/assets/bundles/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('/backend/assets/bundles/jquery-selectric/selectric.css') }}">

    {{-- Template CSS --}}
    <link rel="stylesheet" href="{{ asset('/backend/assets/bundles/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/backend/assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/backend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('/backend/assets/css/components.css') }}">

    {{-- Custom Style CSS --}}
    <link rel="stylesheet" href="{{ asset('/backend/assets/css/custom.css') }}">

    {{-- Favicon Icon --}}
    <link rel='shortcut icon' type='image/x-icon' href='{{ asset('/favicon.svg') }}' />

</head>

<body>

    <div class="loader"></div>

    <div id="app">

        <div class="main-wrapper main-wrapper-1">

            {{-- ############### HEADER SECTION ############### --}}
            @include('backend.admin.body.header')

            {{-- ############### SIDEBAR SECTION ############### --}}
            @include('backend.admin.body.sidebar')

            {{-- ############### INDEX SECTION ############### --}}
            @yield('admin_content')

            {{-- ############### FOOTER SECTION ############### --}}
            @include('backend.admin.body.footer')

        </div>

    </div>


    {{-- CDN Lists --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- General JS Scripts --}}
    <script src="{{ asset('/backend/assets/js/app.min.js') }}"></script>

    {{-- JS Libraies --}}
    <script src="{{ asset('/backend/assets/bundles/chartjs/chart.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/owlcarousel2/dist/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/export-tables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/export-tables/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/export-tables/jszip.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/export-tables/pdfmake.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/export-tables/vfs_fonts.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/datatables/export-tables/buttons.print.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/summernote/summernote-bs4.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/bundles/upload-preview/assets/js/jquery.uploadPreview.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/page/create-post.js') }}"></script>

    {{-- Page Specific JS File --}}
    <script src="{{ asset('/backend/assets/js/page/index.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/page/datatables.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/page/widget-data.js') }}"></script>

    {{-- Template JS File --}}
    <script src="{{ asset('/backend/assets/js/scripts.js') }}"></script>

    {{-- Custom JS Fil --}}
    <script src="{{ asset('/backend/assets/js/custom.js') }}"></script>

    {{-- Footer Script --}}
    <script>
        // Universal modal close handler (supports Bootstrap 4 & 5 attributes)
        $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"]', function(e) {
            var modalEl = $(this).closest('.modal')[0];
            if (!modalEl) return;
            e.preventDefault();
            if (window.bootstrap && bootstrap.Modal && bootstrap.Modal.getInstance(modalEl)) {
                bootstrap.Modal.getInstance(modalEl).hide();
            } else if (typeof $.fn.modal === 'function') {
                $(modalEl).modal('hide');
            }
            setTimeout(function() {
                if ($(modalEl).hasClass('show')) {
                    $(modalEl).removeClass('show').hide().attr('aria-hidden', 'true');
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css({ overflow: '', paddingRight: '' });
                }
            }, 400);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        // Global delete confirmation
        function confirmDelete(onConfirm) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) onConfirm();
            });
        }

        $(document).on('click', '[data-del], a.delete-confirm', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            var url = $(this).attr('data-del') || $(this).attr('href');
            confirmDelete(function () { window.location.href = url; });
        });

        $(document).on('click', '.delete-selected-confirm', function (e) {
            e.preventDefault();
            var form = $(this).closest('form')[0];
            confirmDelete(function () { form.submit(); });
        });
    </script>

    <style>
        .modal.modal-static-shake .modal-dialog {
            animation: modalStaticPulse 0.3s ease-in-out;
        }
        @keyframes modalStaticPulse {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.03); }
            100% { transform: scale(1); }
        }
    </style>
    <script>
        // Static modal: outside click -> zoom effect, no close
        $(document).on('mousedown', '.modal[data-bs-backdrop="static"]', function (e) {
            if (e.target !== this) return;
            var $m = $(this);
            $m.removeClass('modal-static-shake');
            void this.offsetWidth;
            $m.addClass('modal-static-shake');
            setTimeout(function () { $m.removeClass('modal-static-shake'); }, 300);
        });
    </script>

    @yield('footer_script')

</body>

</html>
