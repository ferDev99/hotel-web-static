<!-- about hotel -->
<section class="sc-section about-section">
    <div class="container">
        <div class="row align-items-center">
            <div
                class="col-md-6 order-md-2"
                data-aos="fade-up"
                data-aos-duration="1000"
                data-aos-once="true">
                <div class="sc-text-primary-color">
                    <div class="mb-3">
                        <span><strong>WELCOME TO</strong></span>
                    </div>
                    <div class="mb-3">
                        <h1>{{ env('HOTEL_NAME') }}</h1>
                    </div>
                    <div class="mb-3">
                        <p>
                            Lorem, ipsum dolor sit amet consectetur adipisicing elit.
                            Cupiditate, at. Non laborum aliquid consequuntur ipsum,
                            exercitationem voluptas reprehenderit magni vel sunt rerum
                            voluptates sequi id quod placeat ex deserunt doloribus.
                        </p>
                    </div>
                </div>
                <div>
                    <a class="sc-btn sc-btn-primary px-4" href="{{ url('/about') }}">Read More</a>
                </div>
            </div>
            <div
                class="col-md-6 order-md-1"
                data-aos="fade-up"
                data-aos-duration="1000"
                data-aos-once="true">
                <div class="img-layout">
                    <div class="image-1">
                        <img
                            src="{{ asset('assets/images/home/about-1.jpg') }}"
                            class="img-fluid"
                            alt="HOTEL NAME"
                        />
                    </div>
                    <div class="image-2">
                        <img
                            src="{{ asset('assets/images/home/about-2.jpg') }}"
                            class="img-fluid"
                            alt="HOTEL NAME"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about hotel ends -->