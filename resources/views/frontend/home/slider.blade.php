@php
    $slider = App\Models\Slider::where('status', 'active')->latest()->get();
@endphp

<style>
    .header-carousel-item {
        position: relative;
        width: 100%;
        height: 60vh; /* Adjust based on your needs */
        background-size: cover;
        background-position: center;
    }

    @media (max-width: 768px) {
        .header-carousel-item {
            height: 40vh; /* Adjust for smaller devices */
        }
    }

    @media (max-width: 480px) {
        .header-carousel-item {
            height: 30vh; /* Further adjustment for very small screens */
        }
    }

    .carousel-caption-content {
        position: absolute;
        bottom: 20px;
        left: 10%;
        right: 10%;
        text-align: center;
        background: rgba(0, 0, 0, 0.5); /* Semi-transparent background for readability */
        border-radius: 10px;
    }

    .carousel-caption h1 {
        font-size: 2rem;
    }

    @media (max-width: 768px) {
        .carousel-caption h1 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .carousel-caption h1 {
            font-size: 1.2rem;
        }
    }
</style>

<div class="header-carousel owl-carousel">
    @foreach ($slider as $item)
        <div class="header-carousel-item" style="background-image: url('{{ asset($item->slider_image) }}');">
            {{-- <div class="carousel-caption">
                <div class="carousel-caption-content p-3">
                    <h1 class="text-white fw-bold mb-4" style="letter-spacing: 3px;">{{ $item->title }}</h1>
                    <a class="btn btn-primary rounded-pill text-white" href="{{ $item->link }}" target="_blank">Read More</a>
                </div>
            </div> --}}
        </div>
    @endforeach
</div>

<script>
    $(document).ready(function(){
        $(".header-carousel").owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }
        });
    });
</script>
