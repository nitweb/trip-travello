@extends('frontend.master')

@section('frontend_title', 'Find Tickets | Trip Travello')

@section('frontend_content')

    <style>
        /* Main Card Styling */
        .deal-card {
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
            position: relative;
        }

        /* Image Styling */
        .image-container {
            position: absolute;
            top: 15px;
            left: 15px;
        }

        .airline-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Title Section */
        .deal-title {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-left: 60px;
            /* Add spacing to avoid overlapping the image */
            margin-bottom: 10px;
        }

        .route-info .deal__title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }

        .route-info .airport-code {
            font-size: 18px;
            font-weight: bold;
            color: #d32f2f;
        }

        .route-info .airport-details {
            font-size: 14px;
            color: #757575;
            margin: 5px 0 0;
        }

        .date-info .date {
            font-size: 14px;
            color: #757575;
        }

        /* Action Section */
        .deal-action-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e6e6e6;
            padding-top: 10px;
            margin-top: 10px;
        }

        .price-box .price__num {
            font-size: 20px;
            font-weight: bold;
            color: #ff5722;
        }

        .trip-type {
            font-size: 14px;
            font-weight: bold;
            color: #009688;
        }

        .about-section {
            /* max-width: 900px; */
            margin: 0 auto;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            line-height: 1.8;
            color: #333;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .about-section h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: bold;
            color: #2c3e50;
        }

        .about-section h3 {
            font-size: 20px;
            margin-top: 30px;
            margin-bottom: 10px;
            font-weight: bold;
            color: #34495e;
        }

        .about-section p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .about-section p br {
            margin-top: 10px;
        }
    </style>

    <section class="hero-wrapper hero-wrapper6">
        <div class="hero-box hero-bg-6">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="hero-content">
                            <div class="section-heading">
                                <h2 class="sec__title cd-headline slide d-flex align-items-center">
                                    It's the Time to
                                    <span class="cd-words-wrapper ps-2">
                                        <b class="is-visible">discover</b>
                                        <b>fly far</b>
                                        <b>explore</b>
                                        <b>travel</b>
                                        <b>meet</b>
                                        <b>have fun</b>
                                        <b>run away</b>
                                        <b>rejuvenate</b>
                                        <b>live</b>
                                        <b>relax</b>
                                        <b>enjoy life</b>
                                    </span>
                                </h2>
                            </div>
                        </div>
                        <!-- end hero-content -->
                    </div>
                    <!-- end col-lg-12 -->
                </div>
                <!-- end row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="search-fields-container mt-4">
                            <div class="section-tab section-tab-2 pb-3">
                                <ul class="nav nav-tabs" id="myTab3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="one-way-tab" data-bs-toggle="tab" href="#one-way"
                                            role="tab" aria-controls="one-way" aria-selected="true">
                                            One way
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="round-trip-tab" data-bs-toggle="tab" href="#round-trip"
                                            role="tab" aria-controls="round-trip" aria-selected="false">
                                            Round-trip
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="multi-city-tab" data-bs-toggle="tab" href="#multi-city"
                                            role="tab" aria-controls="multi-city" aria-selected="false">
                                            Multi-city
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- end section-tab -->
                            <div class="tab-content" id="myTabContent3">
                                <div class="tab-pane fade show active" id="one-way" role="tabpanel"
                                    aria-labelledby="one-way-tab">
                                    <div class="contact-form-action">
                                        <form action="#" class="row align-items-center">
                                            <div class="col-lg-6 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying from</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text"
                                                            placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-6">
                                                <div class="input-box">
                                                    <label class="label-text">Flying to</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text"
                                                            placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Departing</label>
                                                    <div class="form-group">
                                                        <span class="la la-calendar form-icon"></span>
                                                        <input class="date-range form-control" type="text"
                                                            name="daterange-single" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Passengers</label>
                                                    <div class="form-group">
                                                        <div class="dropdown dropdown-contain gty-container">
                                                            <a class="dropdown-toggle dropdown-btn" href="#"
                                                                role="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false" data-bs-auto-close="outside">
                                                                <span class="adult" data-text="Adult"
                                                                    data-text-multi="Adults">0 Adult</span>
                                                                -
                                                                <span class="children" data-text="Child"
                                                                    data-text-multi="Children">0 Child</span>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-wrap">
                                                                <div class="dropdown-item">
                                                                    <div
                                                                        class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Adults</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="adult_number"
                                                                                value="0" />
                                                                            <div class="qtyInc">
                                                                                <i class="la la-plus"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="dropdown-item">
                                                                    <div
                                                                        class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Children</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="child_number"
                                                                                value="0" />
                                                                            <div class="qtyInc">
                                                                                <i class="la la-plus"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="dropdown-item">
                                                                    <div
                                                                        class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Infants</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="infants_number"
                                                                                value="0" class="qty-input" />
                                                                            <div class="qtyInc">
                                                                                <i class="la la-plus"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- end dropdown-->
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Coach</label>
                                                    <div
                                                        class="form-group select2-container-wrapper select-contain select-contain-shadow w-auto">
                                                        <select class="select-contain-select">
                                                            <option value="1" selected>Economy</option>
                                                            <option value="2">Business</option>
                                                            <option value="3">First class</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3">
                                                <a href="#!"
                                                    class="theme-btn w-100 text-center margin-top-20px">Search Now</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- end tab-pane -->
                                <div class="tab-pane fade" id="round-trip" role="tabpanel"
                                    aria-labelledby="round-trip-tab">
                                    <div class="contact-form-action">
                                        <form action="#" class="row align-items-center">
                                            <div class="col-lg-6 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying from</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text"
                                                            placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-6">
                                                <div class="input-box">
                                                    <label class="label-text">Flying to</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text"
                                                            placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Departing - Returning</label>
                                                    <div class="form-group">
                                                        <span class="la la-calendar form-icon"></span>
                                                        <input class="date-range form-control" type="text"
                                                            name="daterange" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Passengers</label>
                                                    <div class="form-group">
                                                        <div class="dropdown dropdown-contain gty-container">
                                                            <a class="dropdown-toggle dropdown-btn" href="#"
                                                                role="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false" data-bs-auto-close="outside">
                                                                <span class="adult" data-text="Adult"
                                                                    data-text-multi="Adults">0 Adult</span>
                                                                -
                                                                <span class="children" data-text="Child"
                                                                    data-text-multi="Children">0 Child</span>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-wrap">
                                                                <div class="dropdown-item">
                                                                    <div
                                                                        class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Adults</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="adult_number"
                                                                                value="0" />
                                                                            <div class="qtyInc">
                                                                                <i class="la la-plus"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="dropdown-item">
                                                                    <div
                                                                        class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Children</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="child_number"
                                                                                value="0" />
                                                                            <div class="qtyInc">
                                                                                <i class="la la-plus"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="dropdown-item">
                                                                    <div
                                                                        class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Infants</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="infants_number"
                                                                                value="0" class="qty-input" />
                                                                            <div class="qtyInc">
                                                                                <i class="la la-plus"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- end dropdown-->
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Coach</label>
                                                    <div class="form-group select2-container-wrapper">
                                                        <div class="select-contain select-contain-shadow w-auto">
                                                            <select class="select-contain-select">
                                                                <option value="1" selected>Economy</option>
                                                                <option value="2">Business</option>
                                                                <option value="3">First class</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3">
                                                <a href="#!"
                                                    class="theme-btn w-100 text-center margin-top-20px">Search Now</a>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="advanced-wrap">
                                        <a class="btn collapse-btn theme-btn-hover-gray font-size-15"
                                            data-bs-toggle="collapse" href="#collapseThree" role="button"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Advanced options <i class="la la-angle-down ms-1"></i>
                                        </a>
                                        <div class="collapse pt-3" id="collapseThree">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="input-box">
                                                        <label class="label-text">Preferred airline</label>
                                                        <div class="form-group select2-container-wrapper">
                                                            <div class="select-contain select-contain-shadow w-100">
                                                                <select class="select-contain-select">
                                                                    <option selected="selected" value="">
                                                                        No preference
                                                                    </option>
                                                                    <option value="AN">Advanced Air</option>
                                                                    <option value="A3">Aegean</option>
                                                                    <option value="EI">Aer Lingus</option>
                                                                    <option value="5G">
                                                                        Aerocuahonte / Mayair
                                                                    </option>
                                                                    <option value="SU">
                                                                        Aeroflot-Russian Airlines
                                                                    </option>
                                                                    <option value="AR">
                                                                        Aerolineas Argentinas
                                                                    </option>
                                                                    <option value="VW">Aeromar Airlines</option>
                                                                    <option value="AM">Aeromexico</option>
                                                                    <option value="ZI">Aigle Azur</option>
                                                                    <option value="AH">Air Algerie</option>
                                                                    <option value="KC">Air Astana</option>
                                                                    <option value="UU">Air Austral</option>
                                                                    <option value="BT">Air Baltic</option>
                                                                    <option value="BP">Air Botswana</option>
                                                                    <option value="AC">Air Canada</option>
                                                                    <option value="TX">Air Caraibes</option>
                                                                    <option value="CA">Air China</option>
                                                                    <option value="3E">Air Choice One</option>
                                                                    <option value="XK">Air Corsica</option>
                                                                    <option value="UX">Air Europa</option>
                                                                    <option value="X4">
                                                                        Air Excursions LLC
                                                                    </option>
                                                                    <option value="AF">Air France</option>
                                                                    <option value="NY">
                                                                        Air Iceland Connect
                                                                    </option>
                                                                    <option value="AI">Air India</option>
                                                                    <option value="IG">Air Italy</option>
                                                                    <option value="MD">Air Madagascar</option>
                                                                    <option value="KM">Air Malta</option>
                                                                    <option value="MK">Air Mauritius</option>
                                                                    <option value="9U">Air Moldova</option>
                                                                    <option value="NZ">Air New Zealand</option>
                                                                    <option value="PX">Air Niugini</option>
                                                                    <option value="OG">Air Onix</option>
                                                                    <option value="JU">Air Serbia</option>
                                                                    <option value="TN">Air Tahiti Nui</option>
                                                                    <option value="TS">Air Transat</option>
                                                                    <option value="H/">
                                                                        AirAsia with baggage
                                                                    </option>
                                                                    <option value="AS">Alaska Airlines</option>
                                                                    <option value="AZ">Alitalia</option>
                                                                    <option value="NH">
                                                                        All Nippon Airways
                                                                    </option>
                                                                    <option value="G4">Allegiant Air</option>
                                                                    <option value="AA">
                                                                        American Airlines
                                                                    </option>
                                                                    <option value="OY">
                                                                        Andes Lineas Aereas
                                                                    </option>
                                                                    <option value="OZ">Asiana Airlines</option>
                                                                    <option value="KP">ASKY</option>
                                                                    <option value="OS">
                                                                        Austrian Airlines
                                                                    </option>
                                                                    <option value="AV">Avianca</option>
                                                                    <option value="2K">Avianca Ecuador</option>
                                                                    <option value="9V">Avior Airlines</option>
                                                                    <option value="J2">
                                                                        Azerbaijan Airlines
                                                                    </option>
                                                                    <option value="AD">Azul</option>
                                                                    <option value="JD">
                                                                        Beijing Capital Airlines
                                                                    </option>
                                                                    <option value="0B">BlueAir</option>
                                                                    <option value="OB">
                                                                        Boliviana De Aviacion
                                                                    </option>
                                                                    <option value="4B">Boutique Air</option>
                                                                    <option value="BA">British Airways</option>
                                                                    <option value="SN">
                                                                        Brussels Airlines
                                                                    </option>
                                                                    <option value="A7">Calafia Airlines</option>
                                                                    <option value="K6">
                                                                        Cambodia Angkor Air
                                                                    </option>
                                                                    <option value="BW">
                                                                        Caribbean Airlines
                                                                    </option>
                                                                    <option value="CX">Cathay Pacific</option>
                                                                    <option value="KX">Cayman Airways</option>
                                                                    <option value="CI">China Airlines</option>
                                                                    <option value="MU">
                                                                        China Eastern Airlines
                                                                    </option>
                                                                    <option value="CZ">
                                                                        China Southern Airlines
                                                                    </option>
                                                                    <option value="CC">CM Airlines</option>
                                                                    <option value="DE">Condor</option>
                                                                    <option value="LF">Contour Airlines</option>
                                                                    <option value="CM">Copa</option>
                                                                    <option value="SS">Corsair</option>
                                                                    <option value="OK">Czech Airlines</option>
                                                                    <option value="DL">Delta</option>
                                                                    <option value="KG">
                                                                        Denver Air Connection
                                                                    </option>
                                                                    <option value="U2">easyJet</option>
                                                                    <option value="MS">Egyptair</option>
                                                                    <option value="LY">
                                                                        EL AL Israel Airlines
                                                                    </option>
                                                                    <option value="7Q">Elite Airways</option>
                                                                    <option value="EL">Ellinair</option>
                                                                    <option value="EK">Emirates</option>
                                                                    <option value="ET">
                                                                        Ethiopian Airlines
                                                                    </option>
                                                                    <option value="EY">Etihad Airways</option>
                                                                    <option value="EW">Eurowings</option>
                                                                    <option value="BR">EVA Airways</option>
                                                                    <option value="FJ">Fiji Airways</option>
                                                                    <option value="AY">Finnair</option>
                                                                    <option value="FY">Firefly</option>
                                                                    <option value="F8">Flair Airlines</option>
                                                                    <option value="BE">Flybe</option>
                                                                    <option value="FZ">flydubai</option>
                                                                    <option value="XY">flynas</option>
                                                                    <option value="F9">
                                                                        Frontier Airlines
                                                                    </option>
                                                                    <option value="GA">Garuda Indonesia</option>
                                                                    <option value="GM">Germania Flug AG</option>
                                                                    <option value="4U">Germanwings</option>
                                                                    <option value="G3">
                                                                        GOL Linhas Aereas S.A.
                                                                    </option>
                                                                    <option value="ZK">
                                                                        Great Lakes Airlines
                                                                    </option>
                                                                    <option value="GF">Gulf Air</option>
                                                                    <option value="HU">Hainan Airlines</option>
                                                                    <option value="HA">
                                                                        Hawaiian Airlines
                                                                    </option>
                                                                    <option value="HX">
                                                                        Hong Kong Airlines
                                                                    </option>
                                                                    <option value="IB">Iberia</option>
                                                                    <option value="FI">Icelandair</option>
                                                                    <option value="JY">
                                                                        interCaribbean Airways
                                                                    </option>
                                                                    <option value="4O">Interjet</option>
                                                                    <option value="03">Involatus</option>
                                                                    <option value="JL">Japan Airlines</option>
                                                                    <option value="9W">Jet Airways</option>
                                                                    <option value="B6">JetBlue Airways</option>
                                                                    <option value="DV">
                                                                        JSC Aircompany SCAT
                                                                    </option>
                                                                    <option value="KQ">Kenya Airways</option>
                                                                    <option value="KL">KLM</option>
                                                                    <option value="KE">Korean Air</option>
                                                                    <option value="B0">La Compagnie</option>
                                                                    <option value="LR">LACSA</option>
                                                                    <option value="QV">Lao Airlines</option>
                                                                    <option value="LP">
                                                                        LATAM Airlines Group
                                                                    </option>
                                                                    <option value="LA">
                                                                        LATAM Airlines Group
                                                                    </option>
                                                                    <option value="JJ">
                                                                        LATAM Airlines Group
                                                                    </option>
                                                                    <option value="XL">
                                                                        LATAM Airlines Group
                                                                    </option>
                                                                    <option value="4M">
                                                                        LATAM Airlines Group
                                                                    </option>
                                                                    <option value="W4">LC Peru</option>
                                                                    <option value="LI">Liat</option>
                                                                    <option value="LO">
                                                                        LOT-Polish Airlines
                                                                    </option>
                                                                    <option value="LH">Lufthansa</option>
                                                                    <option value="LG">Luxair</option>
                                                                    <option value="MH">
                                                                        Malaysia Airlines
                                                                    </option>
                                                                    <option value="OD">Malindo Air</option>
                                                                    <option value="2M">Maya Island Air</option>
                                                                    <option value="7M">Mayair</option>
                                                                    <option value="OM">
                                                                        MIAT-Mongolian Airlines
                                                                    </option>
                                                                    <option value="ME">
                                                                        Middle East Airlines
                                                                    </option>
                                                                    <option value="YM">Montenegro</option>
                                                                    <option value="8M">
                                                                        Myanmar Airways International
                                                                    </option>
                                                                    <option value="NO">Neos S.P.A.</option>
                                                                    <option value="RA">Nepal Airlines</option>
                                                                    <option value="NP">Nile Air</option>
                                                                    <option value="W/">
                                                                        NokScoot with baggage
                                                                    </option>
                                                                    <option value="DN">
                                                                        Norwegian Air Argentina
                                                                    </option>
                                                                    <option value="D8">
                                                                        Norwegian Air International Ltd
                                                                    </option>
                                                                    <option value="DY">
                                                                        Norwegian Air Shuttle
                                                                    </option>
                                                                    <option value="DI">Norwegian Air UK</option>
                                                                    <option value="Y/">
                                                                        Olympic Air with baggage
                                                                    </option>
                                                                    <option value="WY">Oman Air</option>
                                                                    <option value="8Q">Onur Air</option>
                                                                    <option value="8P">
                                                                        Pacific Coastal Airlines
                                                                    </option>
                                                                    <option value="PK">
                                                                        Pakistan International Airlines
                                                                    </option>
                                                                    <option value="ZM">Pegasus Asia</option>
                                                                    <option value="KS">PenAir</option>
                                                                    <option value="PR">
                                                                        Philippine Airlines
                                                                    </option>
                                                                    <option value="PU">
                                                                        Plus Ultra Lineas Aereas S. A.
                                                                    </option>
                                                                    <option value="PD">Porter Airlines</option>
                                                                    <option value="PW">PrecisionAir</option>
                                                                    <option value="P0">Proflight Zambia</option>
                                                                    <option value="QF">Qantas Airways</option>
                                                                    <option value="QR">Qatar Airways</option>
                                                                    <option value="7H">Ravn Alaska</option>
                                                                    <option value="WZ">
                                                                        Red Wings Airlines
                                                                    </option>
                                                                    <option value="4P">Regional Sky</option>
                                                                    <option value="AT">Royal Air Maroc</option>
                                                                    <option value="BI">
                                                                        Royal Brunei Airlines
                                                                    </option>
                                                                    <option value="RJ">Royal Jordanian</option>
                                                                    <option value="WB">Rwandair</option>
                                                                    <option value="SK">SAS</option>
                                                                    <option value="S4">
                                                                        SATA International-Azores Airlines S.A.
                                                                    </option>
                                                                    <option value="SV">
                                                                        Saudi Arabian Airlines
                                                                    </option>
                                                                    <option value="/Y">
                                                                        Scoot with baggage
                                                                    </option>
                                                                    <option value="BB">
                                                                        Seaborne Airlines
                                                                    </option>
                                                                    <option value="SC">
                                                                        Shandong Airlines
                                                                    </option>
                                                                    <option value="3U">Sichuan Airlines</option>
                                                                    <option value="3M">Silver Airways</option>
                                                                    <option value="SQ">
                                                                        Singapore Airlines
                                                                    </option>
                                                                    <option value="H2">Sky Airlines</option>
                                                                    <option value="GQ">Sky Express</option>
                                                                    <option value="IE">Solomon Airlines</option>
                                                                    <option value="SA">
                                                                        South African Airways
                                                                    </option>
                                                                    <option value="9X">Southern Airways</option>
                                                                    <option value="NK">Spirit Airlines</option>
                                                                    <option value="UL">
                                                                        SriLankan Airlines
                                                                    </option>
                                                                    <option value="2I">STAR PERU</option>
                                                                    <option value="6G">Sun Air Express</option>
                                                                    <option value="SY">
                                                                        Sun Country Airlines
                                                                    </option>
                                                                    <option value="PY">Surinam Airways</option>
                                                                    <option value="LX">
                                                                        Swiss International Air Lines
                                                                    </option>
                                                                    <option value="WO">Swoop</option>
                                                                    <option value="DT">
                                                                        TAAG Angola Airlines
                                                                    </option>
                                                                    <option value="TA">TACA Airlines</option>
                                                                    <option value="VR">
                                                                        TACV-Cabo Verde Airlines
                                                                    </option>
                                                                    <option value="5U">TAG Airlines</option>
                                                                    <option value="EQ">Tame</option>
                                                                    <option value="TP">TAP Portugal</option>
                                                                    <option value="RO">
                                                                        Tarom-Romanian Air Transport
                                                                    </option>
                                                                    <option value="TG">
                                                                        Thai Airways International
                                                                    </option>
                                                                    <option value="MT">
                                                                        Thomas Cook Airlines
                                                                    </option>
                                                                    <option value="/X">
                                                                        Tigerair Australia with Bag
                                                                    </option>
                                                                    <option value="IT">Tigerair Taiwan</option>
                                                                    <option value="/Z">
                                                                        Tigerair Taiwan with bag
                                                                    </option>
                                                                    <option value="TJ">
                                                                        Tradewind Aviation
                                                                    </option>
                                                                    <option value="9N">Tropic Air</option>
                                                                    <option value="TB">TUI fly</option>
                                                                    <option value="TK">Turkish Airlines</option>
                                                                    <option value="PS">
                                                                        Ukraine International Airlines
                                                                    </option>
                                                                    <option value="UA">United</option>
                                                                    <option value="UT">Utair Aviation</option>
                                                                    <option value="HY">
                                                                        Uzbekistan Airways
                                                                    </option>
                                                                    <option value="VN">Vietnam Airlines</option>
                                                                    <option value="VX">Virgin America</option>
                                                                    <option value="VS">Virgin Atlantic</option>
                                                                    <option value="VA">Virgin Australia</option>
                                                                    <option value="V2">Vision Airlines</option>
                                                                    <option value="VB">Viva Aerobus</option>
                                                                    <option value="F1">
                                                                        Viva Air Colombia
                                                                    </option>
                                                                    <option value="VV">
                                                                        Viva Airlines Peru
                                                                    </option>
                                                                    <option value="Y4">Volaris</option>
                                                                    <option value="V7">Volotea</option>
                                                                    <option value="VY">Vueling Airlines</option>
                                                                    <option value="WS">WestJet</option>
                                                                    <option value="WM">
                                                                        Windward Island Airways International
                                                                    </option>
                                                                    <option value="MF">Xiamen Airlines</option>
                                                                    <option value="SE">XL Airways</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end advanced-wrap -->
                                </div>
                                <!-- end tab-pane -->
                                <div class="tab-pane fade multi-flight-wrap" id="multi-city" role="tabpanel"
                                    aria-labelledby="multi-city-tab">
                                    <div class="contact-form-action multi-flight-field d-flex align-items-center">
                                        <form action="#" class="row flex-grow-1 align-items-center">
                                            <div class="col-lg-4 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying from</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text"
                                                            placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-4 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying to</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text"
                                                            placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-4">
                                                <div class="input-box">
                                                    <label class="label-text">Departing</label>
                                                    <div class="form-group">
                                                        <span class="la la-calendar form-icon"></span>
                                                        <input class="date-range form-control date-multi-picker"
                                                            type="text" name="daterange-single" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                        </form>
                                        <div class="multi-flight-delete-wrap pt-3 ps-3">
                                            <button class="multi-flight-remove" type="button">
                                                <i class="la la-remove"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-lg-3 pe-0">
                                            <div class="form-group">
                                                <button class="theme-btn add-flight-btn margin-top-40px w-100"
                                                    type="button">
                                                    <i class="la la-plus me-1"></i>Add another flight
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Passengers</label>
                                                <div class="form-group">
                                                    <div class="dropdown dropdown-contain gty-container">
                                                        <a class="dropdown-toggle dropdown-btn" href="#"
                                                            role="button" data-bs-toggle="dropdown"
                                                            aria-expanded="false" data-bs-auto-close="outside">
                                                            <span class="adult" data-text="Adult"
                                                                data-text-multi="Adults">0 Adult</span>
                                                            -
                                                            <span class="children" data-text="Child"
                                                                data-text-multi="Children">0 Child</span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-wrap">
                                                            <div class="dropdown-item">
                                                                <div
                                                                    class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Adults</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="adult_number"
                                                                            value="0" />
                                                                        <div class="qtyInc">
                                                                            <i class="la la-plus"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-item">
                                                                <div
                                                                    class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Children</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="child_number"
                                                                            value="0" />
                                                                        <div class="qtyInc">
                                                                            <i class="la la-plus"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-item">
                                                                <div
                                                                    class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Infants</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="infants_number"
                                                                            value="0" class="qty-input" />
                                                                        <div class="qtyInc">
                                                                            <i class="la la-plus"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end dropdown-->
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                        <div class="col-lg-3 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Coach</label>
                                                <div class="form-group select2-container-wrapper">
                                                    <div class="select-contain select-contain-shadow w-auto">
                                                        <select class="select-contain-select">
                                                            <option value="1" selected>Economy</option>
                                                            <option value="2">Business</option>
                                                            <option value="3">First class</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                        <div class="col-lg-3">
                                            <a href="#!" class="theme-btn w-100 text-center margin-top-20px">Search
                                                Now</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- end tab-pane -->
                            </div>
                        </div>
                        <!-- end main-search-input -->
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
            <svg class="hero-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                <path d="M761.9,40.6L643.1,24L333.9,93.8L0.1,1H0v99h1000V1"></path>
            </svg>
        </div>
    </section>

    <section class="info-area info-bg padding-top-90px padding-bottom-70px">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading text-center">
                        <h2 class="sec__title">Why fly Trip Travello?</h2>
                    </div>
                    <!-- end section-heading -->
                </div>
                <!-- end col-lg-12 -->
            </div>
            <!-- end row -->
            <div class="row padding-top-60px">
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb text-color-2">
                            <i class="la la-briefcase"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">Bags fly free</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb-2 text-color-3">
                            <i class="la la-exchange"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">No change fees</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb-3 text-color-4">
                            <i class="la la-wifi"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">Gate to gate WiFi</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb-4 text-color-5">
                            <i class="la la-plane"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">Fly in comfort</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>

    {{-- <section class="deal padding-top-60px padding-bottom-80px">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-2"></div>

                <div class="col-lg-8">

                    <div class="section-heading text-center">

                        <h2 class="sec__title">Cheap Flights on Biman Bangladesh Airlines</h2>

                        <p class="sec__desc pt-3">

                            Search and Book Biman Bangladesh Airlines flights at one place quickly and easily. Find all the

                            popular domestic and international routes at the lowest fare

                        </p>

                    </div>

                </div>

                <div class="col-lg-2"></div>

            </div>

            <div class="row padding-top-50px">

                <div class="col-lg-12">

                    <div class="popular-round-trip-wrap">

                        <div class="row">

                            <div class="col-lg-6">
                                <div class="deal-card">
                                    <div class="image-container">
                                        <img src="{{ asset('/frontend/images/airline-img2.png') }}" alt="air-line-img"
                                            class="airline-logo" />
                                    </div>
                                    <div class="deal-title d-flex justify-content-between align-items-start">
                                        <div class="route-info">
                                            <h3 class="deal__title">
                                                <span class="airport-code">DAC</span>
                                                <i class="la la-long-arrow-alt-right mx-2"></i>
                                                <span class="airport-code">FCO</span>
                                            </h3>
                                            <p class="airport-details">Hazrat Shahjalal → Leonardo da Vinci</p>
                                        </div>
                                        <div class="date-info">
                                            <span class="date">27 Jan, Mon</span>
                                        </div>
                                    </div>
                                    <div class="deal-action-box d-flex justify-content-between align-items-center">
                                        <div class="price-box">
                                            <span class="price__num">৳249,087</span>
                                        </div>
                                        <span class="trip-type">OneWay</span>
                                    </div>
                                </div>
                            </div>



                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section> --}}

    <section class="about-section padding-top-60px padding-bottom-80px">

        <div class="container">

            <div class="">
                <h2>About Biman Bangladesh Airlines</h2>
                <p>
                    Biman Bangladesh Airlines, popularly known as the Biman, is Bangladesh’s national carrier. Bearing the
                    IATA code BG and callsign Bangladesh, Biman successfully operates across national and international
                    routes with the largest Aircraft Fleet in Bangladesh.
                </p>

                <h3>Biman Bangladesh Airline Online Booking is Available on ShareTrip</h3>
                <p>
                    ShareTrip ensures a hassle-free, easy and reliable Biman Bangladesh Airlines booking. Get flight tickets
                    to and from domestic or international destinations on Biman Bangladesh on ShareTrip, where you can
                    ensure your tickets online in a few steps. Check the ShareTrip website or App, choose your desired Biman
                    Bangladesh flight, and even get a special discount. Learn more about Bangladesh Biman flight schedule
                    and prices on ShareTrip.
                </p>
                <p>
                    Get the cheapest Bangladesh Biman ticket on ShareTrip. Latest Biman Bangladesh Airlines flight schedule
                    is available at affordable rates only on ShareTrip, which provides a convenient platform to book your
                    trip easily. At ShareTrip, we constantly update the comprehensive flight schedule to ensure the most
                    up-to-date timings of flights operating on domestic and international routes by Biman. Easily compare
                    flight times, price, arrivals, and destinations of your choice. Get Biman Bangladesh Airlines tickets
                    through ShareTrip and find amazing deals and special discounts. Book flight tickets online, get the best
                    rates and enjoy cheaper Fly Biman airfare whenever you travel.
                </p>

                <h3>Biman Bangladesh Airlines Top Domestic Routes</h3>
                <p>
                    Popular domestic destinations for Biman Bangladesh Airlines are:<br>
                    Dhaka to Chittagong, Chittagong to Dhaka, Dhaka to Sylhet, Sylhet to Dhaka, Dhaka to Cox’s Bazar, Cox’s
                    Bazar to Dhaka, Dhaka to Saidpur, Saidpur to Dhaka, Dhaka to Jashore, Jashore to Dhaka, Dhaka to
                    Barisal, Barisal to Dhaka, Dhaka to Rajshahi, Rajshahi to Dhaka and so on.
                </p>

                <h3>Biman Bangladesh Airlines Top International Routes</h3>
                <p>
                    Popular international destinations for Biman Bangladesh Airlines are:<br>
                    Dhaka to Riyadh & Riyadh to Dhaka, Dhaka to Madinah & Madinah to Dhaka, Dhaka to Dammam & Dammam to
                    Dhaka, Dhaka To Jeddah & Jeddah to Dhaka, Dhaka to Dubai & Dubai to Dhaka, Dhaka to Abu Dhabi & Abu
                    Dhabi to Dhaka, Dhaka to London & London to Dhaka, Dhaka to Delhi & Delhi to Dhaka, Dhaka to Kolkata &
                    Kolkata to Dhaka, Dhaka to Kuala Lumpur & Kuala Lumpur to Dhaka and so on.
                </p>
            </div>


        </div>

    </section>

    <section class="faq-area section--padding">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="section-heading text-center">
                        <h2 class="sec__title">Frequently Asked Questions</h2>
                        <p class="sec__desc pt-3">
                            Trip Travello Flights offers a variety of options at the cheapest prices on domestic &
                            international routes. Choose the best from the top airlines on triptravello.com
                        </p>
                    </div>
                </div>
                <div class="col-lg-2"></div>
            </div>

            <div class="row padding-top-60px">

                <div class="col-lg-2"></div>

                <div class="col-lg-8">
                    <div class="accordion accordion-item" id="accordionExample">

                        <div class="card">
                            <div class="card-header" id="faqHeadingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne"
                                        aria-expanded="true" aria-controls="faqCollapseOne">
                                        <span>To which destinations does Biman Bangladesh Airlines fly?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqHeadingOne"
                                data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        Biman Bangladesh Airlines flies directly to 16 international and eight domestic
                                        destinations, including Dhaka, Saidpur, Cox's Bazar, Chittagong and Sylhet.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo"
                                        aria-expanded="false" aria-controls="faqCollapseTwo">
                                        <span>Why use ShareTrip to book Biman Bangladesh Airlines flights?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqHeadingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        We are the approved agent for Biman Bangladesh Airlines, and we find you the best
                                        rates/flights. With us, you will get the lowest fares and the best suitable options
                                        for your trip without worrying about any hidden fees.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingThree">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree"
                                        aria-expanded="false" aria-controls="faqCollapseThree">
                                        <span>What is my allowance for checked baggage?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseThree" class="collapse" aria-labelledby="faqHeadingThree"
                                data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p><strong>Free Baggage Allowance For Business Class:</strong> Two pieces of bags having
                                        a maximum weight of 30 KGs.</p>

                                    <p>The sum of 3 dimensions such as length, breadth, and heights must not exceed 158
                                        centimetres or 62 inches for an individual piece.</p>

                                    <p>&nbsp;</p>

                                    <p><strong>Free Baggage Allowance For Economy Class:</strong> Two pieces of bags having
                                        a maximum weight of 20 KGs.</p>

                                    <p>The sum of 3 dimensions such as length, breadth and heights must not exceed 158
                                        centimetres or 62 inches for an individual piece.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingFour">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour"
                                        aria-expanded="false" aria-controls="faqCollapseFour">
                                        <span>What is my allowance for an infant's checked baggage?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseFour" class="collapse" aria-labelledby="faqHeadingFour"
                                data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p><strong>Free Baggage Allowance:</strong> Per piece is limited to 10 KGs.</p>

                                    <p>The sum of 3 dimensions such as length, breadth and heights must not exceed 115
                                        centimetres or 45 inches for an individual piece.</p>

                                    <p>Moreover, one collapsible infant car seat or carrycot is subject to space
                                        availability.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingFive">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFive"
                                        aria-expanded="false" aria-controls="faqCollapseFive">
                                        <span>How will my baggage allowance be calculated?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseFive" class="collapse" aria-labelledby="faqHeadingFive"
                                data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        Your baggage allowance is calculated by piece or weight based on the flight route.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingSix">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseSix"
                                        aria-expanded="false" aria-controls="faqCollapseSix">
                                        <span>Can I cancel my booking?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseSix" class="collapse" aria-labelledby="faqHeadingSix"
                                data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        According to the Biman Bangladesh Airlines Cancellation Policy, any passenger may
                                        cancel a booked flight within the first 24 hours of purchase on any Biman Bangladesh
                                        Airlines ticket. To learn more from Biman Bangladesh Airlines Refund Policy.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-2"></div>

            </div>

        </div>
    </section>

    <section class="deal padding-top-60px padding-bottom-80px about-section">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="section-heading text-center">
                        <h2 class="sec__title">Similar Airlines</h2>
                        <p class="sec__desc pt-3">
                            You can search & book flights at one place quickly and easily. Find all available airlines to
                            same or the popular routes at lowest airfares
                        </p>
                    </div>
                </div>
                <div class="col-lg-2"></div>
            </div>

            <div class="row padding-top-50px">

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_02.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">US-Bangla Airlines</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_03.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">NOVOAIR</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_04.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Air Astra</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_05.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Emirates</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_06.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Singapore Airlines</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_07.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Turkish Airlines</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_08.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Qatar Airways</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_09.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Malaysia Airlines</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_10.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Vistara</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 responsive-column">
                    <div class="deal-list">
                        <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                            <img class="img-fluid custom_search_top_airlines_image"
                                src="{{ asset('/frontend/images/search_top_airlines_11.png') }}" alt="">
                            <h5 class="title">
                                <a href="{{ route('frontend.airline') }}">Etihad Airways</a>
                            </h5>
                            <span class="font-weight-bold font-size-18 ms-auto"><svg width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z"
                                        fill="#9BA6B2"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z"
                                        fill="#9BA6B2"></path>
                                </svg></span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

@endsection
