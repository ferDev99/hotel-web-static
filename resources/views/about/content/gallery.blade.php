<div class="carousel"
    data-aos="fade-up"
    data-aos-duration="1000"
    data-aos-once="true"
    data-aos-delay="750">
    <ul class="slides">

        <input type="radio" name="radio-buttons" id="img-1" checked />
        <li class="slide-container">
            <div class="slide-image">
                <img src="{{ asset('assets/images/about-us/gallery-1.jpg')}}">
            </div>
            <div class="carousel-controls">
                <label for="img-3" class="prev-slide">
                <span>&lsaquo;</span>
                </label>
                <label for="img-2" class="next-slide">
                <span>&rsaquo;</span>
                </label>
            </div>
        </li>

        <input type="radio" name="radio-buttons" id="img-2" />
        <li class="slide-container">
            <div class="slide-image">
                <img src="{{ asset('assets/images/about-us/gallery-2.jpg')}}">
            </div>
            <div class="carousel-controls">
                <label for="img-1" class="prev-slide">
                <span>&lsaquo;</span>
                </label>
                <label for="img-3" class="next-slide">
                <span>&rsaquo;</span>
                </label>
            </div>
        </li>
        
        <input type="radio" name="radio-buttons" id="img-3" />
        <li class="slide-container">
            <div class="slide-image">
                <img src="{{ asset('assets/images/about-us/gallery-3.jpg')}}">
            </div>
            <div class="carousel-controls">
                <label for="img-2" class="prev-slide">
                <span>&lsaquo;</span>
                </label>
                <label for="img-4" class="next-slide">
                <span>&rsaquo;</span>
                </label>
            </div>
        </li>
        
        <input type="radio" name="radio-buttons" id="img-4" />
        <li class="slide-container">
            <div class="slide-image">
                <img src="{{ asset('assets/images/about-us/gallery-4.jpg')}}">
            </div>
            <div class="carousel-controls">
                <label for="img-3" class="prev-slide">
                <span>&lsaquo;</span>
                </label>
                <label for="img-1" class="next-slide">
                <span>&rsaquo;</span>
                </label>
            </div>
        </li>

        <div class="carousel-dots">
            <label for="img-1" class="carousel-dot" id="img-dot-1"></label>
            <label for="img-2" class="carousel-dot" id="img-dot-2"></label>
            <label for="img-3" class="carousel-dot" id="img-dot-3"></label>
            <label for="img-4" class="carousel-dot" id="img-dot-4"></label>
        </div>
    </ul>
</div>