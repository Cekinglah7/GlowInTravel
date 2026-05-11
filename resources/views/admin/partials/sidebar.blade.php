<!-- sidebar starts -->
<nav class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('assets/images/growintravel-logoblue.png') }}" alt="logo" class="w-80 logo-img">
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item mb-3">
                <a href="{{ url('/admin/dashboard') }}"
                    class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6" style="width: 24px; height: 24px;">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="link-title">Dashboard</span>
                </a>
            </li>


            <label class="sidebar-label" style="color: grey; font-size: 10px; margin-left: 14px"
                for=""><strong>MANAJAMEN PACKAGE &
                    LAYANAN</strong>
            </label>
            @php
                $isAdditionalsPage =
                    request()->is('admin/additional-services') || request()->is('admin/additional-services/*');

                $isAdditionalCategoriesPage =
                    request()->is('admin/additional-service-categories') ||
                    request()->is('admin/additional-service-categories/*');

                $isAnyAdditionalsPage = $isAdditionalsPage || $isAdditionalCategoriesPage;
            @endphp

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#additional-services"
                    aria-expanded="{{ $isAnyAdditionalsPage ? 'true' : 'false' }}"
                    class="nav-link {{ $isAnyAdditionalsPage ? 'active' : 'collapsed' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="link-title">Additional</span>
                    <i class="link-arrow" data-feather="chevron-down" style="margin-left:auto; margin-right:12px;"></i>
                </a>

                <div class="collapse {{ $isAnyAdditionalsPage ? 'show' : '' }}" id="additional-services">
                    <ul class="nav sub-menu" style="padding-inline-start: 22px">
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/additional-services') }}"
                                class="nav-link ps-3 {{ $isAdditionalsPage ? 'active' : '' }}">
                                List Additional
                            </a>
                        </li>
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/additional-service-categories') }}"
                                class="nav-link ps-3 {{ $isAdditionalCategoriesPage ? 'active' : '' }}">
                                Kategori Additional
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            @php
                $isAmenitiesPage = request()->is('admin/amenities') || request()->is('admin/amenities/*');

                $isIconsPage = request()->is('admin/icons') || request()->is('admin/icons/*');

                $isAnyAmenityPage = $isAmenitiesPage || $isIconsPage;
            @endphp

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#amenities"
                    aria-expanded="{{ $isAnyAmenityPage ? 'true' : 'false' }}"
                    class="nav-link {{ $isAnyAmenityPage ? 'active' : 'collapsed' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M16.712 4.33a9.027 9.027 0 0 1 1.652 1.306c.51.51.944 1.064 1.306 1.652M16.712 4.33l-3.448 4.138m3.448-4.138a9.014 9.014 0 0 0-9.424 0M19.67 7.288l-4.138 3.448m4.138-3.448a9.014 9.014 0 0 1 0 9.424m-4.138-5.976a3.736 3.736 0 0 0-.88-1.388 3.737 3.737 0 0 0-1.388-.88m2.268 2.268a3.765 3.765 0 0 1 0 2.528m-2.268-4.796a3.765 3.765 0 0 0-2.528 0m4.796 4.796c-.181.506-.475.982-.88 1.388a3.736 3.736 0 0 1-1.388.88m2.268-2.268 4.138 3.448m0 0a9.027 9.027 0 0 1-1.306 1.652c-.51.51-1.064.944-1.652 1.306m0 0-3.448-4.138m3.448 4.138a9.014 9.014 0 0 1-9.424 0m5.976-4.138a3.765 3.765 0 0 1-2.528 0m0 0a3.736 3.736 0 0 1-1.388-.88 3.737 3.737 0 0 1-.88-1.388m2.268 2.268L7.288 19.67m0 0a9.024 9.024 0 0 1-1.652-1.306 9.027 9.027 0 0 1-1.306-1.652m0 0 4.138-3.448M4.33 16.712a9.014 9.014 0 0 1 0-9.424m4.138 5.976a3.765 3.765 0 0 1 0-2.528m0 0c.181-.506.475-.982.88-1.388a3.736 3.736 0 0 1 1.388-.88m-2.268 2.268L4.33 7.288m6.406 1.18L7.288 4.33m0 0a9.024 9.024 0 0 0-1.652 1.306A9.025 9.025 0 0 0 4.33 7.288" />
                    </svg>
                    <span class="link-title">Amenities</span>
                    <i class="link-arrow" data-feather="chevron-down" style="margin-left:auto; margin-right:12px;"></i>
                </a>

                <div class="collapse {{ $isAnyAmenityPage ? 'show' : '' }}" id="amenities">
                    <ul class="nav sub-menu" style="padding-inline-start: 22px" style="padding-inline-start: 22px">
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/amenities') }}"
                                class="nav-link ps-3 {{ $isAmenitiesPage ? 'active' : '' }}">
                                List Amenities
                            </a>
                        </li>
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/icons') }}"
                                class="nav-link ps-3 {{ $isIconsPage ? 'active' : '' }}">
                                Icon Amenities
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            @php
                $isDestinasiPage = request()->is('admin/destinations') || request()->is('admin/destinations/*');

                $isPreviewPage =
                    request()->is('admin/preview-destination-pages') || request()->is('admin/preview-destination-pages');

                $isAnyDestinasiPage = $isDestinasiPage || $isPreviewPage;
            @endphp

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#destinasi"
                    aria-expanded="{{ $isAnyDestinasiPage ? 'true' : 'false' }}"
                    class="nav-link {{ $isAnyDestinasiPage ? 'active' : 'collapsed' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5}
                        stroke="currentColor" className="size-6" style="width: 24px; height: 24px;">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    <span class="link-title">Destinasi</span>
                    <i class="link-arrow" data-feather="chevron-down" style="margin-left:auto; margin-right:12px;"></i>
                </a>

                <div class="collapse {{ $isAnyDestinasiPage ? 'show' : '' }}" id="destinasi">
                    <ul class="nav sub-menu" style="padding-inline-start: 22px">
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/destinations') }}"
                                class="nav-link ps-3 {{ $isDestinasiPage ? 'active' : '' }}">
                                List destinasi
                            </a>
                        </li>
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/preview-destination-pages') }}"
                                class="nav-link ps-3 {{ $isPreviewPage ? 'active' : '' }}">
                                Preview destinasi
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item mb-3">
                <a href="{{ url('/admin/packages') }}"
                    class="nav-link {{ request()->is('admin/packages') || request()->is('admin/packages/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5}
                        stroke="currentColor" className="size-6" style="width: 24px; height: 24px;">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span class="link-title">Packages</span>
                </a>
            </li>




            <label class="sidebar-label" style="color: grey; font-size: 10px; margin-left: 14px"
                for=""><strong>PEMESANAN &
                    PENGGUNA</strong>
            </label>
            <li class="nav-item">
                <a href="{{ url('/admin/bookings') }}"
                    class="nav-link {{ request()->is('admin/bookings') || request()->is('admin/bookings/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M11.98 21q-3.605-3.212-5.292-5.888T5 9.942q0-3.06 2.105-5Q9.21 3 11.98 3q3.579 0 5.376 2.523t1.605 5.927l2.369-2.465l.688.688l-3.557 3.654l-3.558-3.654l.688-.688l2.37 2.465q.25-3.417-1.478-5.434Q14.756 4 11.98 4Q9.456 4 7.728 5.752T6 10.006q0 2.113 1.427 4.425t4.535 5.227l1.175-1.154q.617-.608.965-.975q-.183-.256-.296-.55t-.114-.633q0-.838.581-1.419t1.42-.58t1.409.58t.571 1.42q0 .837-.58 1.409t-1.42.571q-.22 0-.41-.035q-.192-.034-.386-.123q-.648.673-1.384 1.381T11.981 21" />
                    </svg>
                    <span class="link-title">Bookings</span>
                </a>
            </li>



            @php
                $isCalendarPage = request()->is('admin/calendar') || request()->is('admin/calendar/*');

                $isSeasonsPage = request()->is('admin/seasons') || request()->is('admin/seasons/*');

                $isAnyCalendarPage = $isCalendarPage || $isSeasonsPage;
            @endphp


            <li class="nav-item ">
                <a data-bs-toggle="collapse" href="#dropcalendar"
                    aria-expanded="{{ $isAnyCalendarPage ? 'true' : 'false' }}"
                    class="nav-link {{ $isAnyCalendarPage ? 'active' : 'collapsed' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5}
                        stroke="currentColor" className="size-6" style="width: 24px; height: 24px;">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M6.75 2.994v2.25m10.5-2.25v2.25m-14.252 13.5V7.491a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v11.251m-18 0a2.25 2.25 0 0 0 2.25 2.25h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5m-6.75-6h2.25m-9 2.25h4.5m.002-2.25h.005v.006H12v-.006Zm-.001 4.5h.006v.006h-.006v-.005Zm-2.25.001h.005v.006H9.75v-.006Zm-2.25 0h.005v.005h-.006v-.005Zm6.75-2.247h.005v.005h-.005v-.005Zm0 2.247h.006v.006h-.006v-.006Zm2.25-2.248h.006V15H16.5v-.005Z" />
                    </svg>
                    <span class="link-title">Kalender</span>
                    <i class="link-arrow" data-feather="chevron-down"
                        style="margin-left:auto; margin-right:12px;"></i>
                </a>

                <div class="collapse {{ $isAnyCalendarPage ? 'show' : '' }}" id="dropcalendar">
                    <ul class="nav sub-menu" style="padding-inline-start: 22px">
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/calendar') }}"
                                class="nav-link ps-3 {{ $isCalendarPage ? 'active' : '' }}">
                                Jadwal Pemesanan
                            </a>
                        </li>
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/seasons') }}"
                                class="nav-link ps-3 {{ $isSeasonsPage ? 'active' : '' }}">
                                Jadwal High Season
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ url('/admin/travelers') }}"
                    class="nav-link {{ request()->is('admin/travelers') || request()->is('admin/travelers/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 24px; height: 24px;" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M7.616 21v-1q-.667 0-1.141-.475T6 18.386v-9.77q0-.666.475-1.14T7.615 7h2.289V4.577q0-.31.23-.54t.539-.23h2.654q.31 0 .54.23t.23.54V7h2.288q.666 0 1.14.475T18 8.615v9.77q0 .666-.475 1.14t-1.14.475v1h-1v-1h-6.77v1zm3.288-14h2.192V4.808h-2.192zM12 12.385q1.325 0 2.588-.338T17 11.035v-2.42q0-.269-.173-.442T16.385 8h-8.77q-.269 0-.442.173T7 8.616v2.419q1.15.675 2.413 1.012t2.587.338m-.5 2v-1.012q-1.184-.086-2.31-.375T7 12.169v6.216q0 .269.173.442t.443.173h8.769q.269 0 .442-.173t.173-.442v-6.216q-1.065.54-2.19.829t-2.31.375v1.012zm.5-2.216" />
                    </svg> <span class="link-title">Travelers</span>
                </a>
            </li>




            <label class="sidebar-label" style="color: grey; font-size: 10px; margin-left: 14px"
                for=""><strong>PROMOSI &
                    KOMUNIKASI</strong>
            </label>
            <li class="nav-item">
                <a href="{{ url('/admin/enquiries') }}"
                    class="nav-link {{ request()->is('admin/enquiries') || request()->is('admin/enquiries/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="roun
                        d"
                            d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                    </svg>
                    <span class="link-title">Enquiries</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/coupons') }}"
                    class="nav-link {{ request()->is('admin/coupons') || request()->is('admin/coupons/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="m8.99 14.993 6-6m6 3.001c0 1.268-.63 2.39-1.593 3.069a3.746 3.746 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043 3.745 3.745 0 0 1-3.068 1.593c-1.268 0-2.39-.63-3.068-1.593a3.745 3.745 0 0 1-3.296-1.043 3.746 3.746 0 0 1-1.043-3.297 3.746 3.746 0 0 1-1.593-3.068c0-1.268.63-2.39 1.593-3.068a3.746 3.746 0 0 1 1.043-3.297 3.745 3.745 0 0 1 3.296-1.042 3.745 3.745 0 0 1 3.068-1.594c1.268 0 2.39.63 3.068 1.593a3.745 3.745 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.297 3.746 3.746 0 0 1 1.593 3.068ZM9.74 9.743h.008v.007H9.74v-.007Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm4.125 4.5h.008v.008h-.008v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span class="link-title">Kupon</span>
                </a>
            </li>

            <li class="nav-item  mb-3">
                <a href="{{ url('/admin/reviews') }}"
                    class="nav-link {{ request()->is('admin/reviews') || request()->is('admin/review/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                    </svg>
                    <span class="link-title">Review</span>
                </a>
            </li>




            @php
                $isInformationsPage = request()->is('admin/informations') || request()->is('admin/informations/*');

                $isTypesPage = request()->is('admin/information-types') || request()->is('admin/information-types/*');

                $isAnyInformationsPage = $isInformationsPage || $isTypesPage;
            @endphp

            <label class="sidebar-label" style="color: grey; font-size: 10px; margin-left: 14px"
                for=""><strong>KONTEN &
                    INFORMASI</strong>
            </label>
            <li class="nav-item">
                <a href="{{ url('/admin/faqs') }}"
                    class="nav-link {{ request()->is('admin/faqs') || request()->is('admin/faq/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                    </svg>

                    <span class="link-title">FAQ</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('/admin/carousels') }}"
                    class="nav-link {{ request()->is('admin/carousels') || request()->is('admin/carousels/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                    </svg>
                    <span class="link-title">Carousel</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ url('/admin/galleries') }}"
                    class="nav-link {{ request()->is('admin/galleries') || request()->is('admin/galleries/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span class="link-title">Galeri</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#informations"
                    aria-expanded="{{ $isAnyInformationsPage ? 'true' : 'false' }}"
                    class="nav-link {{ $isAnyInformationsPage ? 'active' : 'collapsed' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                    </svg>
                    <span class="link-title">Informasi</span>
                    <i class="link-arrow" data-feather="chevron-down"
                        style="margin-left:auto; margin-right:12px;"></i>
                </a>

                <div class="collapse {{ $isAnyInformationsPage ? 'show' : '' }}" id="informations">
                    <ul class="nav sub-menu" style="padding-inline-start: 22px">
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/informations') }}"
                                class="nav-link ps-3 {{ $isInformationsPage ? 'active' : '' }}">
                                List Informasi
                            </a>
                        </li>
                        <li class="nav-item ps-2">
                            <a href="{{ url('admin/information-types') }}"
                                class="nav-link ps-3 {{ $isTypesPage ? 'active' : '' }}">
                                Kategori Informasi
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ url('/admin/policies') }}"
                    class="nav-link {{ request()->is('admin/policies') || request()->is('admin/policies/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="width: 24px; height: 24px;"
                        viewBox="0 0 24 24" stroke-width="{1.5}" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>

                    <span class="link-title">Policy</span>
                </a>
            </li>

            <label class="sidebar-label" style="color: grey; font-size: 10px; margin-left: 14px"
                for=""><strong>KEMITRAAN &
                    PARTNER</strong>
            </label>
            <li class="nav-item">
                <a href="{{ url('/admin/partnerships') }}"
                    class="nav-link {{ request()->is('admin/partnerships') || request()->is('admin/partnerships/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 24px; height: 24px;" viewBox="0 0 640 512">
                        <path fill="currentColor"
                            d="m272.2 64.6l-51.1 51.1c-15.3 4.2-29.5 11.9-41.5 22.5L153 161.9c-10.2 9.1-23.5 14.1-37.2 14.1H96v128c20.4.6 39.8 8.9 54.3 23.4l35.6 35.6l7 7l27 27c6.2 6.2 16.4 6.2 22.6 0c1.7-1.7 3-3.7 3.7-5.8c2.8-7.7 9.3-13.5 17.3-15.3s16.4.6 22.2 6.5l10.8 10.6c11.6 11.6 30.4 11.6 41.9 0c5.4-5.4 8.3-12.3 8.6-19.4c.4-8.8 5.6-16.6 13.6-20.4s17.3-3 24.4 2.1c9.4 6.7 22.5 5.8 30.9-2.6c9.4-9.4 9.4-24.6 0-33.9L340.1 243l-35.8 33c-27.3 25.2-69.2 25.6-97 .9c-31.7-28.2-32.4-77.4-1.6-106.5l70.1-66.2C303.2 78.4 339.4 64 377.1 64c36.1 0 71 13.3 97.9 37.2l30.1 26.8H624c8.8 0 16 7.2 16 16v208c0 17.7-14.3 32-32 32h-32c-11.8 0-22.2-6.4-27.7-16h-84.9c-3.4 6.7-7.9 13.1-13.5 18.7c-17.1 17.1-40.8 23.8-63 20.1c-3.6 7.3-8.5 14.1-14.6 20.2c-27.3 27.3-70 30-100.4 8.1c-25.1 20.8-62.5 19.5-86-4.1L159 404l-7-7l-35.6-35.6c-5.5-5.5-12.7-8.7-20.4-9.3c0 17.6-14.4 31.9-32 31.9H32c-17.7 0-32-14.3-32-32V144c0-8.8 7.2-16 16-16h99.8c2 0 3.9-.7 5.3-2l26.5-23.6C175.5 77.7 211.4 64 248.7 64H259c4.4 0 8.9.2 13.2.6M544 320V176h-48c-5.9 0-11.6-2.2-15.9-6.1l-36.9-32.8C425 120.9 401.5 112 377.1 112c-25.4 0-49.8 9.7-68.3 27.1l-70.1 66.2c-10.3 9.8-10.1 26.3.5 35.7c9.3 8.3 23.4 8.1 32.5-.3l71.9-66.4c9.7-9 24.9-8.4 33.9 1.4s8.4 24.9-1.4 33.9l-.8.8l74.4 74.4c10 10 16.5 22.3 19.4 35.1h74.8zM64 336a16 16 0 1 0-32 0a16 16 0 1 0 32 0m528 16a16 16 0 1 0 0-32a16 16 0 1 0 0 32">
                        </path>
                    </svg>
                    <span class="link-title">Partnership</span>
                </a>
            </li>



        </ul>
    </div>
</nav>
<!-- sidebar Ends -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggler = document.querySelector('.sidebar-toggler');
        const sidebar = document.querySelector('.sidebar');

        toggler.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            toggler.classList.toggle('not-active');
        });
    });
</script>
