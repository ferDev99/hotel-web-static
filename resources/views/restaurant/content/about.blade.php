<section class="sc-section about-section">
    <div class="container">

        <div
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true">
            <p class="sub-label sc-text-primary-color text-center">
                WELCOME TO {{ strtoupper(env('HOTEL_NAME')) }}
            </p>
        </div>
        
        <div  
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true"
            data-aos-delay="250">
            <h2 class="title sc-text-primary-color text-center">
                Serving You a Perfect Dining Experience
            </h2>
        </div>
        
        <div
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true">
            <p class="text-center">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Adipisci dolore nobis libero tempore deserunt quaerat. <br> Quam delectus voluptas modi earum nobis, deserunt nostrum deleniti odit consequuntur numquam nam. Tempora, alias.
            </p>
        </div>

        <div class="mt-5">
            <div class="row g-0 box-content">
                <div class="col-lg-6"
                    data-aos="fade-up"
                    data-aos-duration="1000"
                    data-aos-once="true">
                    <div class="meal-hours-content text-center">
                        <h3>
                            Meal Hours
                        </h3>
    
                        <div class="mt-3">
                            <span>Breakfast (Daily): 07:00AM ~ 10:00AM</span>
                        </div>
    
                        <div>
                            <span>Lunch (Daily): 11:30AM ~ 03:00PM</span>
                        </div>
    
                        <div>
                            <span>Dinner (Daily): 06:00PM ~ 09:00PM</span>
                        </div>
    
                        <div>
                            <span>Dress Code: Casual</span>
                        </div>
    
                        <div class="mt-5">
                            <p>
                                Reservation by Phone:
                            </p>
                            <p class="fw-bold fs-5">
                                +63 992 750 3075
                            </p class="fw-bold">
                        </div>

                        <div  class="mt-5">
                            <a type="button" class="sc-btn sc-btn-secondary">
                                Download our Menu
                            </a>
                        </div>
                    </div>

                </div>
                <div class="col-lg-6"
                    data-aos="fade-up"
                    data-aos-duration="1000"
                    data-aos-once="true">
                    <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="true">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('assets/images/restaurant/about-1.jpg') }}" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('assets/images/restaurant/about-2.jpg') }}" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('assets/images/restaurant/about-3.jpg') }}" class="d-block w-100" alt="...">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                          <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                          <span class="carousel-control-next-icon" aria-hidden="true"></span>
                          <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>