<section class="sc-section about-section">
    <div class="container text-center">

        <div
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true">
            <p class="sub-label sc-text-primary-color">
                WELCOME TO {{ strtoupper(env('HOTEL_NAME')) }}
            </p>
        </div>
        
        <div  
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true"
            data-aos-delay="250">
            <h2 class="title sc-text-primary-color">
                Exceptional Rooms, Satisfying Service <br> and Memorable Experience
            </h2>
        </div>
        
        <div
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true"
            data-aos-delay="500">
            <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Adipisci dolore nobis libero tempore deserunt quaerat. <br> Quam delectus voluptas modi earum nobis, deserunt nostrum deleniti odit consequuntur numquam nam. Tempora, alias.
            </p>
        </div>

        <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="true">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/images/about-us/gallery-1.jpg') }}" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/about-us/gallery-2.jpg') }}" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/about-us/gallery-3.jpg') }}" class="d-block w-100" alt="...">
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
</section>