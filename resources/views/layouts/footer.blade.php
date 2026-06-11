<!-- footer menu -->
<footer class="sc-footer">
    <div class="container">
        <div class="row g-4 sc-text-light-color">
            <div class="col-lg-5">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <h2>{{ env('HOTEL_NAME')}}</h2>
                </a>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut,
                    sapiente explicabo incidunt dolorem fugit laboriosam eaque. Mollitia voluptates voluptas odit.
                </p>

                <div class="mt-2">
                    <a href="#">
                        <span style="margin-right: 10px;">
                            <i class="fa-brands fa-square-facebook fa-xl sc-text-light-color"></i>
                        </span>
                    </a>
                    <a href="#">
                        <span style="margin-right: 10px;">
                            <i class="fa-brands fa-square-instagram fa-xl sc-text-light-color"></i>
                        </span>
                    </a>
                    <a href="#">
                        <span style="margin-right: 10px;">
                            <i class="fa-brands fa-x-twitter fa-xl sc-text-light-color"></i>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <h4>Reach Out</h4>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <p>Email: {{ env('COMPANY_EMAIL') }}</p>
                    </li>
                    <li class="nav-item">
                        <p>Contact: {{ env('COMPANY_CONTACT_NO') }}</p>
                    </li>
                    <li class="nav-item">
                        <p>Address: {{ env('COMPANY_ADDRESS') }}</p>
                    </li>
                </ul>
            </div>
            <div class="col-lg-2">
                <h4>Quick Links</h4>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link"  href="{{ url('/events') }}">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"  href="{{ url('/about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"  href="{{ url('/contact') }}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="text-center mt-5 sc-text-light-color">

            <hr class="sc-text-light-color" />

            <p style="margin-bottom: 0px;">
                &copy; {{ now()->format('Y')}} {{ env('HOTEL_NAME')}}. All rights reserved.
            </p>
            <small>Developed and Maintained by <a href="https://www.scope88.com" class="sc-text-light-color">Scope88</a></small>
        </div>
    </div>

</footer>
<!-- footer menu ends -->