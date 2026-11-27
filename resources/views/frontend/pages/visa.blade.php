@extends('frontend.master')

@section('frontend_title', 'Visa | Trip Travello')

@section('frontend_content')

    {{-- ############### Visa Search ############### --}}
    @php $bc = breadcrumb('visa'); @endphp
    <section class="breadcrumb-area bread-bg" {!! breadcrumbStyle($bc) !!}>

        <div class="breadcrumb-wrap">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-lg-12">

                        <div class="search-result-content">

                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <div class="breadcrumb-content">
                                        <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Visa Search Result' }}</h2>
                                @if ($bc && $bc->subtitle)
                                    <p class="sec__desc text-white pt-2">{{ $bc->subtitle }}</p>
                                @endif
                            </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="breadcrumb-list text-end">
                                        <ul class="list-items">
                                            <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                            <li>{{ $bc->title ?? 'Visa Search Result' }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="bread-svg-box">
            <svg class="bread-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
                <polygon points="100 0 50 10 0 0 0 10 100 10"></polygon>
            </svg>
        </div>

    </section>

    {{-- ############### Search Form (outside cover) ############### --}}
    <section class="search-form-area pt-0 pb-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="search-result-content">
                        <div class="search-fields-container">

                                <div class="contact-form-action">

                                    <form id="visa-search-form" class="row align-items-center" onsubmit="return redirectToVisaDetails()">
                                        <div class="col-lg-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">COUNTRY</label>
                                                <div class="form-group select2-container-wrapper">
                                                    <div class="select-contain w-auto">
                                                        <select class="select-contain-select" name="country" id="country-select" required>
                                                            <option value="" selected>Select destination</option>
                                                            @foreach (array_unique($visa_country_name) as $country)
                                                                <option value="{{ $country }}">{{ $country }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">VISA TYPE</label>
                                                <div class="form-group select-contain select2-container-wrapper w-auto">
                                                    <select class="select-contain-select" name="visa_type" id="visa-type-select" required>
                                                        <option value="" selected>Select type</option>
                                                        @if (is_array(App\Inc\Settings::getGlobalVisaType()))
                                                            @foreach (App\Inc\Settings::getGlobalVisaType() as $visaKey => $visaName)
                                                                <option value="{{ $visaKey }}" {{ old('visa_type') == $visaKey ? 'selected' : '' }}>
                                                                    {{ $visaName }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="btn-box pt-3">
                                            <button type="submit" class="theme-btn">Search Now</button>
                                        </div>
                                        <div class="col-lg-12 text-center">
                                            <div class="error-message mt-2 text-danger" id="error-message"></div>
                                        </div>
                                    </form>

                                </div>

                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ############### Card Area ############### --}}
    <section class="card-area section--padding">

        <div class="container">

            <div class="row">

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <a class="d-block" href="{{ route('frontend.visa') }}">
                                <img src="{{ asset('/frontend/images/visa_tourist.jpg') }}" alt="Destination-img" />
                            </a>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="{{ route('frontend.visa') }}">Tourist Visa</a>
                            </h3>
                            <p class="card-meta mt-2" style="text-align: justify">For those seeking a visa for tourism
                                purposes, we offer a range of tourist visas that are designed to facilitate the travel of
                                individuals and families to various destinations around the world.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <a class="d-block" href="{{ route('frontend.visa') }}">
                                <img src="{{ asset('/frontend/images/visa_student.jpeg') }}" alt="Destination-img" />
                            </a>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="{{ route('frontend.visa') }}">Student Visa</a>
                            </h3>
                            <p class="card-meta mt-2" style="text-align: justify">For those seeking a visa for education
                                purposes, we offer a range of student visas that are designed to facilitate the travel of
                                students to various educational institutions in different countries.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <a class="d-block" href="{{ route('frontend.visa') }}">
                                <img src="{{ asset('/frontend/images/visa_work.jpg') }}" alt="Destination-img" />
                            </a>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="{{ route('frontend.visa') }}">Work Permit Visa</a>
                            </h3>
                            <p class="card-meta mt-2" style="text-align: justify">For those seeking a visa for work
                                purposes, we offer a range of work permit visas that are designed to facilitate the travel
                                of individuals and businesses to various countries around the world.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <a class="d-block" href="{{ route('frontend.visa') }}">
                                <img src="{{ asset('/frontend/images/visa_medical.jpg') }}" alt="Destination-img" />
                            </a>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="{{ route('frontend.visa') }}">Medical Visa</a>
                            </h3>
                            <p class="card-meta mt-2" style="text-align: justify">For those seeking medical treatment
                                abroad, we offer a range of medical visas that are designed to facilitate the travel of
                                individuals and businesses to various countries around the world.</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <script>
        function redirectToVisaDetails() {
            const country = document.getElementById('country-select').value.trim();
            const visaType = document.getElementById('visa-type-select').value.trim();

            const countrySlug = country.toLowerCase().replace(/\s+/g, '-');
            const visaTypeSlug = visaType.toLowerCase().replace(/\s+/g, '-');

            const url = `/visa/${countrySlug}-${visaTypeSlug}`;
            fetch(url, {
                    method: 'HEAD'
                })
                .then(response => {
                    if (response.ok) {
                        window.location.href = url;
                    } else {
                        document.getElementById('error-message').innerHTML =
                            `Visa not available in ${visaType == 'tourist' ? 'Tourist' : visaType == 'student' ? 'Student' : visaType == 'work_permit' ? 'Work Permit' : 'Medical'} for ${country}. Please choose a different type.`;
                    }
                })
                .catch(error => console.error('Error:', error));

            return false; // Prevent form submission
        }
    </script>

@endsection
