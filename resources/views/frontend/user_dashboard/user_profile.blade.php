@extends('frontend.master')

@section('frontend_title', 'User Dashboard | Trip Travello')

@section('frontend_content')

    @php
        $user = Auth::user();
        // Default avatar (inline SVG, works even if no file exists)
        $defaultAvatar = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#eef0f5"/><circle cx="50" cy="38" r="18" fill="#b8bfcc"/><path d="M16 90c4-20 18-30 34-30s30 10 34 30z" fill="#b8bfcc"/></svg>');
        $avatarUrl = $user->thumbnail && is_file(public_path($user->thumbnail)) ? asset($user->thumbnail) . '?v=' . optional($user->updated_at)->timestamp : $defaultAvatar;
        $bookingTabs = [
            ['id' => 'flight', 'label' => 'Flight', 'icon' => 'la-plane', 'count' => $flightBookings->count()],
            ['id' => 'hotel', 'label' => 'Hotel', 'icon' => 'la-hotel', 'count' => $hotelBookings->count()],
            ['id' => 'visa', 'label' => 'Visa', 'icon' => 'la-passport', 'count' => $visaBookings->count()],
            ['id' => 'umrah-hajj', 'label' => 'Umrah Hajj', 'icon' => 'la-kaaba', 'count' => $umrahHajjBookings->count()],
            ['id' => 'tour', 'label' => 'Tour Package', 'icon' => 'la-suitcase', 'count' => $tourBookings->count()],
        ];
        $totalBookings = collect($bookingTabs)->sum('count');
        $statusClass = fn($s) => match ($s) { 'Confirmed' => 'ud-badge-success', 'Cancelled' => 'ud-badge-danger', default => 'ud-badge-warning' };

        // Recent activity across all booking types
        $recent = collect()
            ->merge($flightBookings->map(fn($b) => ['type' => 'Flight', 'icon' => 'la-plane', 'title' => $b->flying_from . ' → ' . $b->flying_to, 'date' => $b->created_at, 'status' => $b->status]))
            ->merge($hotelBookings->map(fn($b) => ['type' => 'Hotel', 'icon' => 'la-hotel', 'title' => $b->hotel->name ?? 'Hotel', 'date' => $b->created_at, 'status' => $b->status]))
            ->merge($visaBookings->map(fn($b) => ['type' => 'Visa', 'icon' => 'la-passport', 'title' => trim(($b->visa->country_name ?? '') . ' ' . ($b->visa->visa_type ?? '')) ?: 'Visa', 'date' => $b->created_at, 'status' => $b->status]))
            ->merge($umrahHajjBookings->map(fn($b) => ['type' => 'Umrah Hajj', 'icon' => 'la-kaaba', 'title' => $b->umrahHajj->visa_type ?? 'Umrah Hajj', 'date' => $b->created_at, 'status' => $b->status]))
            ->merge($tourBookings->map(fn($b) => ['type' => 'Tour Package', 'icon' => 'la-suitcase', 'title' => $b->tourPackage->name ?? 'Tour Package', 'date' => $b->created_at, 'status' => $b->status]))
            ->sortByDesc('date')->take(5);
    @endphp

    <section class="ud-area padding-top-100px padding-bottom-60px">
        <div class="container">

            @include('widgets.errors')
            @include('widgets.success')

            <div class="row g-4">

                {{-- ==================== SIDEBAR ==================== --}}
                <div class="col-lg-3">
                    <aside class="ud-sidebar">
                        <div class="ud-profile">
                            <img src="{{ $avatarUrl }}" data-default="{{ $defaultAvatar }}" alt="{{ $user->name }}" class="ud-avatar" onerror="this.onerror=null;this.src=this.dataset.default;">
                            <h5 class="ud-name">{{ $user->name }}</h5>
                            <p class="ud-email">{{ $user->email }}</p>
                        </div>

                        <nav class="nav flex-column ud-nav" role="tablist">
                            <span class="ud-nav-label">Main</span>
                            <a class="ud-nav-link active" data-bs-toggle="tab" href="#overview" role="tab"><i class="la la-th-large"></i> Dashboard</a>

                            <span class="ud-nav-label">My Bookings</span>
                            @foreach ($bookingTabs as $bt)
                                <a class="ud-nav-link" id="{{ $bt['id'] }}-bookings-tab" data-bs-toggle="tab" href="#{{ $bt['id'] }}-bookings" role="tab">
                                    <i class="la {{ $bt['icon'] }}"></i> {{ $bt['label'] }}
                                    <span class="ud-count">{{ $bt['count'] }}</span>
                                </a>
                            @endforeach

                            <span class="ud-nav-label">Account</span>
                            <a class="ud-nav-link" id="edit-profile-tab" data-bs-toggle="tab" href="#edit-profile" role="tab"><i class="la la-user-edit"></i> Edit Profile</a>
                            <a class="ud-nav-link" id="change-password-tab" data-bs-toggle="tab" href="#change-password" role="tab"><i class="la la-lock"></i> Change Password</a>
                            <form action="{{ route('user.logout') }}" method="POST" class="userLogout">
                                @csrf
                                <button type="submit" class="ud-nav-link ud-logout"><i class="la la-sign-out"></i> Logout</button>
                            </form>
                        </nav>
                    </aside>
                </div>

                {{-- ==================== CONTENT ==================== --}}
                <div class="col-lg-9">
                    <div class="tab-content">

                        {{-- #################### Overview #################### --}}
                        <div class="tab-pane fade show active" id="overview" role="tabpanel">
                            <div class="ud-welcome">
                                <div>
                                    <h3>Welcome back, {{ explode(' ', $user->name)[0] }}! 👋</h3>
                                    <p>You have made <strong>{{ $totalBookings }}</strong> booking{{ $totalBookings == 1 ? '' : 's' }} with Trip Travello.</p>
                                </div>
                                <a href="{{ route('frontend.index') }}" class="theme-btn theme-btn-small">Book New Trip</a>
                            </div>

                            <div class="row g-3 mb-4">
                                @foreach ($bookingTabs as $bt)
                                    <div class="col-6 col-md-4 col-xl">
                                        <a href="#" class="ud-stat" data-target-tab="{{ $bt['id'] }}-bookings-tab">
                                            <span class="ud-stat-icon"><i class="la {{ $bt['icon'] }}"></i></span>
                                            <h4>{{ $bt['count'] }}</h4>
                                            <small>{{ $bt['label'] }}</small>
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                            <div class="row g-4">
                                <div class="col-md-7">
                                    <div class="ud-card h-100">
                                        <div class="ud-card-head"><h5>Recent Bookings</h5></div>
                                        <div class="ud-card-body p-0">
                                            @forelse ($recent as $r)
                                                <div class="ud-recent">
                                                    <span class="ud-recent-icon"><i class="la {{ $r['icon'] }}"></i></span>
                                                    <div class="flex-grow-1 min-w-0">
                                                        <div class="ud-recent-title text-truncate">{{ $r['title'] }}</div>
                                                        <small class="text-muted">{{ $r['type'] }} · {{ $r['date']?->format('d M Y') }}</small>
                                                    </div>
                                                    <span class="ud-badge {{ $statusClass($r['status']) }}">{{ $r['status'] }}</span>
                                                </div>
                                            @empty
                                                <p class="text-muted text-center py-5 mb-0">No bookings yet.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="ud-card h-100">
                                        <div class="ud-card-head d-flex justify-content-between align-items-center">
                                            <h5>Profile Info</h5>
                                            <a href="#" class="ud-link" data-target-tab="edit-profile-tab">Edit</a>
                                        </div>
                                        <div class="ud-card-body">
                                            <ul class="ud-info">
                                                <li><i class="la la-user"></i><div><small>Full Name</small>{{ $user->name }}</div></li>
                                                <li><i class="la la-envelope"></i><div><small>Email</small>{{ $user->email }}</div></li>
                                                <li><i class="la la-phone"></i><div><small>Phone</small>{{ $user->phone ?: '-' }}</div></li>
                                                <li><i class="la la-map-marker"></i><div><small>Address</small>{{ $user->address ?: '-' }}</div></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- #################### Flight Bookings #################### --}}
                        <div class="tab-pane fade" id="flight-bookings" role="tabpanel">
                            @component('frontend.user_dashboard.booking_table', ['title' => 'Flight Bookings', 'items' => $flightBookings, 'heads' => ['From', 'To', 'Departing', 'Returning', 'Passengers', 'Class']])
                                @foreach ($flightBookings as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->flying_from }}</td>
                                        <td>{{ $item->flying_to }}</td>
                                        <td>{{ $item->departing }}</td>
                                        <td>{{ $item->returning ?: '-' }}</td>
                                        <td>{{ $item->passengers }}</td>
                                        <td>{{ $item->coach }}</td>
                                        <td>{{ $item->created_at?->format('d M Y') }}</td>
                                        <td><span class="ud-badge {{ $statusClass($item->status) }}">{{ $item->status }}</span></td>
                                    </tr>
                                @endforeach
                            @endcomponent
                        </div>

                        {{-- #################### Hotel Bookings #################### --}}
                        <div class="tab-pane fade" id="hotel-bookings" role="tabpanel">
                            @component('frontend.user_dashboard.booking_table', ['title' => 'Hotel Bookings', 'items' => $hotelBookings, 'heads' => ['Hotel', 'Room', 'Check In', 'Check Out', 'Guests', 'Total Price']])
                                @foreach ($hotelBookings as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->hotel->name ?? '-' }}</td>
                                        <td>{{ $item->room->room_type ?? '-' }}</td>
                                        <td>{{ $item->check_in_date }}</td>
                                        <td>{{ $item->check_out_date }}</td>
                                        <td>{{ $item->adults }} Adult{{ $item->children ? ', ' . $item->children . ' Child' : '' }}{{ $item->infants ? ', ' . $item->infants . ' Infant' : '' }}</td>
                                        <td>{{ number_format((float) $item->total_price, 2) }}</td>
                                        <td>{{ $item->created_at?->format('d M Y') }}</td>
                                        <td><span class="ud-badge {{ $statusClass($item->status) }}">{{ $item->status }}</span></td>
                                    </tr>
                                @endforeach
                            @endcomponent
                        </div>

                        {{-- #################### Visa Bookings #################### --}}
                        <div class="tab-pane fade" id="visa-bookings" role="tabpanel">
                            @component('frontend.user_dashboard.booking_table', ['title' => 'Visa Bookings', 'items' => $visaBookings, 'heads' => ['Country', 'Visa Type', 'Processing Time', 'Fee']])
                                @foreach ($visaBookings as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->visa->country_name ?? '-' }}</td>
                                        <td>{{ $item->visa->visa_type ?? '-' }}</td>
                                        <td>{{ $item->visa->processing_time ?? '-' }}</td>
                                        <td>{{ $item->visa->processing_fee_without_transfer ?? '-' }}</td>
                                        <td>{{ $item->created_at?->format('d M Y') }}</td>
                                        <td><span class="ud-badge {{ $statusClass($item->status) }}">{{ $item->status }}</span></td>
                                    </tr>
                                @endforeach
                            @endcomponent
                        </div>

                        {{-- #################### Umrah Hajj Bookings #################### --}}
                        <div class="tab-pane fade" id="umrah-hajj-bookings" role="tabpanel">
                            @component('frontend.user_dashboard.booking_table', ['title' => 'Umrah Hajj Bookings', 'items' => $umrahHajjBookings, 'heads' => ['Country', 'Type', 'Processing Time', 'Fee']])
                                @foreach ($umrahHajjBookings as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->umrahHajj->country_name ?? '-' }}</td>
                                        <td>{{ $item->umrahHajj->visa_type ?? '-' }}</td>
                                        <td>{{ $item->umrahHajj->processing_time ?? '-' }}</td>
                                        <td>{{ $item->umrahHajj->processing_fee_without_transfer ?? '-' }}</td>
                                        <td>{{ $item->created_at?->format('d M Y') }}</td>
                                        <td><span class="ud-badge {{ $statusClass($item->status) }}">{{ $item->status }}</span></td>
                                    </tr>
                                @endforeach
                            @endcomponent
                        </div>

                        {{-- #################### Tour Package Bookings #################### --}}
                        <div class="tab-pane fade" id="tour-bookings" role="tabpanel">
                            @component('frontend.user_dashboard.booking_table', ['title' => 'Tour Package Bookings', 'items' => $tourBookings, 'heads' => ['Package', 'Duration', 'Group Size', 'Price']])
                                @foreach ($tourBookings as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if ($item->tourPackage)
                                                <a href="{{ Route::has('frontend.tour.package.details') ? route('frontend.tour.package.details', $item->tourPackage->slug) : '#' }}">{{ $item->tourPackage->name }}</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $item->tourPackage->day ?? '-' }}</td>
                                        <td>{{ $item->tourPackage->group_size ?? '-' }}</td>
                                        <td>{{ $item->tourPackage->total_price ?? '-' }}</td>
                                        <td>{{ $item->created_at?->format('d M Y') }}</td>
                                        <td><span class="ud-badge {{ $statusClass($item->status) }}">{{ $item->status }}</span></td>
                                    </tr>
                                @endforeach
                            @endcomponent
                        </div>

                        {{-- #################### Edit Profile #################### --}}
                        <div class="tab-pane fade" id="edit-profile" role="tabpanel">
                            <div class="form-box mb-0">
                                <div class="form-title-wrap"><h3 class="title">Edit Profile</h3></div>
                                <div class="form-content">
                                    <div class="contact-form-action">
                                        <form method="post" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ Auth::user()->id }}">
                                            <div class="input-box">
                                                <label class="label-text">Profile Image</label>
                                                <div class="ud-photo">
                                                    <img src="{{ $avatarUrl }}" data-default="{{ $defaultAvatar }}" id="udPhotoPreview" alt="Profile image" onerror="this.onerror=null;this.src=this.dataset.default;">
                                                    <div class="ud-photo-info">
                                                        <label for="udPhotoInput" class="theme-btn theme-btn-small mb-2"><i class="la la-camera me-1"></i> Change Photo</label>
                                                        <input type="file" name="thumbnail" id="udPhotoInput" accept="image/*" hidden>
                                                        <small class="d-block text-muted" id="udPhotoName">JPG, PNG or GIF. Max 1MB.</small>
                                                        <button type="button" class="btn btn-link p-0 text-danger small d-none" id="udPhotoReset">Cancel new photo</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Full Name</label>
                                                <div class="form-group">
                                                    <span class="la la-user form-icon"></span>
                                                    <input class="form-control" type="text" name="name" value="{{ Auth::user()->name }}" placeholder="Enter full name" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Email Address</label>
                                                <div class="form-group">
                                                    <span class="la la-envelope-o form-icon"></span>
                                                    <input class="form-control" type="email" name="email" value="{{ Auth::user()->email }}" placeholder="Enter email address" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Phone Number</label>
                                                <div class="form-group">
                                                    <span class="la la-phone form-icon"></span>
                                                    <input class="form-control" type="text" name="phone" value="{{ Auth::user()->phone }}" placeholder="Enter phone number" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Address</label>
                                                <div class="form-group">
                                                    <span class="la la-map form-icon"></span>
                                                    <input class="form-control" type="text" name="address" value="{{ Auth::user()->address }}" placeholder="Enter address" />
                                                </div>
                                            </div>
                                            <div class="btn-box">
                                                <button type="submit" class="theme-btn">
                                                    Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- #################### Change Password #################### --}}
                        <div class="tab-pane fade" id="change-password" role="tabpanel">
                            <div class="form-box mb-0">
                                <div class="form-title-wrap"><h3 class="title">Change Password</h3></div>
                                <div class="form-content">
                                    <div class="contact-form-action">
                                        <form method="post" action="{{ route('user.password.update') }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ Auth::user()->id }}">
                                            <div class="input-box">
                                                <label class="label-text">Current Password</label>
                                                <div class="form-group">
                                                    <span class="la la-lock form-icon"></span>
                                                    <input class="form-control" type="password" name="old_password" placeholder="••••••••" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">New Password</label>
                                                <div class="form-group">
                                                    <span class="la la-lock form-icon"></span>
                                                    <input class="form-control" type="password" name="new_password" placeholder="••••••••" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Confirm New Password</label>
                                                <div class="form-group">
                                                    <span class="la la-lock form-icon"></span>
                                                    <input class="form-control" type="password" name="new_password_confirmation" placeholder="••••••••" />
                                                </div>
                                            </div>
                                            <div class="btn-box">
                                                <button type="submit" class="theme-btn">
                                                    Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .ud-area { background: #f7f8fc; }
        .ud-sidebar { background: #fff; border-radius: 14px; box-shadow: 0 4px 24px rgba(14, 30, 62, .06); overflow: hidden; position: sticky; top: 100px; }
        .ud-profile { text-align: center; padding: 28px 20px 22px; background: linear-gradient(135deg, #d91213, #8C43FF); color: #fff; }
        .ud-avatar { width: 84px; height: 84px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(255,255,255,.6); margin-bottom: 10px; }
        .ud-name { color: #fff; margin: 0; font-size: 18px; font-weight: 600; }
        .ud-email { color: rgba(255,255,255,.85); margin: 2px 0 0; font-size: 13px; word-break: break-all; }
        .ud-nav { padding: 10px 12px 16px; }
        .ud-nav-label { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #9aa1b1; font-weight: 600; padding: 14px 12px 6px; }
        .ud-nav-link { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; border-radius: 8px; color: #3d4451; font-weight: 500; font-size: 15px; background: none; border: 0; text-align: left; transition: .2s; }
        .ud-nav-link i { font-size: 20px; color: #8C43FF; width: 22px; }
        .ud-nav-link:hover { background: #f4effe; color: #8C43FF; }
        .ud-nav-link.active { background: #d91213; color: #fff; }
        .ud-nav-link.active i { color: #fff; }
        .ud-count { margin-left: auto; min-width: 24px; padding: 1px 7px; border-radius: 20px; background: #eef0f5; color: #3d4451; font-size: 12px; text-align: center; }
        .ud-nav-link.active .ud-count { background: rgba(255,255,255,.25); color: #fff; }
        .ud-logout, .ud-logout i { color: #d91213 !important; }
        .ud-logout:hover { background: #fdecec; }

        .ud-welcome { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; background: #fff; border-radius: 14px; padding: 24px; margin-bottom: 20px; box-shadow: 0 4px 24px rgba(14, 30, 62, .06); }
        .ud-welcome h3 { font-size: 22px; margin: 0 0 4px; }
        .ud-welcome p { margin: 0; color: #6b7280; }

        .ud-stat { display: block; text-align: center; background: #fff; border-radius: 14px; padding: 18px 10px; box-shadow: 0 4px 24px rgba(14, 30, 62, .06); transition: .2s; }
        .ud-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(14, 30, 62, .1); }
        .ud-stat-icon { display: inline-flex; width: 44px; height: 44px; border-radius: 12px; align-items: center; justify-content: center; background: #f4effe; color: #8C43FF; font-size: 24px; }
        .ud-stat h4 { color: #d91213; font-size: 24px; margin: 8px 0 0; font-weight: 700; }
        .ud-stat small { color: #6b7280; }

        .ud-card { background: #fff; border-radius: 14px; box-shadow: 0 4px 24px rgba(14, 30, 62, .06); }
        .ud-card-head { padding: 16px 20px; border-bottom: 1px solid #eef0f5; }
        .ud-card-head h5 { margin: 0; font-size: 17px; }
        .ud-card-body { padding: 16px 20px; }
        .ud-link { color: #d91213; font-weight: 500; font-size: 14px; }
        .ud-recent { display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-bottom: 1px solid #f2f3f7; }
        .ud-recent:last-child { border-bottom: 0; }
        .ud-recent-icon { flex: 0 0 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; background: #f4effe; color: #8C43FF; font-size: 20px; }
        .ud-recent-title { font-weight: 500; color: #1f2937; }
        .min-w-0 { min-width: 0; }
        .ud-info { list-style: none; padding: 0; margin: 0; }
        .ud-info li { display: flex; gap: 12px; padding: 8px 0; color: #1f2937; word-break: break-word; }
        .ud-info i { font-size: 20px; color: #8C43FF; margin-top: 4px; }
        .ud-info small { display: block; color: #9aa1b1; font-size: 12px; }

        .ud-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .ud-badge-success { background: #e7f8ef; color: #16a34a; }
        .ud-badge-danger { background: #fdecec; color: #d91213; }
        .ud-badge-warning { background: #fff6e0; color: #b7791f; }

        #myTabcontent .form-box, .ud-area .form-box { border-radius: 14px; overflow: hidden; border: 0; box-shadow: 0 4px 24px rgba(14, 30, 62, .06); }
        .ud-area .table thead th { background: #f7f8fc; font-size: 13px; text-transform: uppercase; color: #6b7280; border-bottom: 0; white-space: nowrap; }
        .ud-area .table td { white-space: nowrap; }

        .ud-photo { display: flex; align-items: center; gap: 20px; padding: 16px; border: 1px dashed #d6dae3; border-radius: 12px; background: #fafbfd; }
        .ud-photo img { width: 96px; height: 96px; border-radius: 50%; object-fit: cover; border: 3px solid #fff; box-shadow: 0 2px 10px rgba(0,0,0,.1); flex-shrink: 0; }
        .ud-photo label.theme-btn { cursor: pointer; }

        @media (max-width: 991px) {
            .ud-sidebar { position: static; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Overview cards / links switch the sidebar tab
            document.querySelectorAll('[data-target-tab]').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    var tab = document.getElementById(el.dataset.targetTab);
                    if (tab && window.bootstrap) bootstrap.Tab.getOrCreateInstance(tab).show();
                });
            });

            // Single active state in sidebar + remember tab in URL hash
            document.querySelectorAll('.ud-nav [data-bs-toggle="tab"]').forEach(function (link) {
                link.addEventListener('shown.bs.tab', function () {
                    history.replaceState(null, '', link.getAttribute('href'));
                    if (window.innerWidth < 992) document.querySelector('.tab-content').scrollIntoView({ behavior: 'smooth' });
                });
            });
            // Profile image preview
            var input = document.getElementById('udPhotoInput');
            var preview = document.getElementById('udPhotoPreview');
            var nameEl = document.getElementById('udPhotoName');
            var resetBtn = document.getElementById('udPhotoReset');
            if (input && preview) {
                var original = preview.src, originalText = nameEl.textContent;
                input.addEventListener('change', function () {
                    var file = input.files[0];
                    if (!file) return;
                    if (!file.type.startsWith('image/')) {
                        alert('Please select an image file.');
                        input.value = '';
                        return;
                    }
                    preview.src = URL.createObjectURL(file);
                    nameEl.textContent = file.name + (file.size > 1024 * 1024 ? ' (too large, max 1MB)' : '');
                    nameEl.classList.toggle('text-danger', file.size > 1024 * 1024);
                    resetBtn.classList.remove('d-none');
                });
                resetBtn.addEventListener('click', function () {
                    input.value = '';
                    preview.src = original;
                    nameEl.textContent = originalText;
                    nameEl.classList.remove('text-danger');
                    resetBtn.classList.add('d-none');
                });
            }

            var hash = window.location.hash;
            if (hash) {
                var link = document.querySelector('.ud-nav [href="' + hash + '"]');
                if (link && window.bootstrap) bootstrap.Tab.getOrCreateInstance(link).show();
            }
        });
    </script>

@endsection
