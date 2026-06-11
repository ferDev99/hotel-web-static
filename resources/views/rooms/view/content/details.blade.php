<div class="container room-details">

    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <h2 class="sc-text-primary-color fw-bold" id="sc-room-name">
                
            </h2>
        
            <div class="room-icons">
                <div class="icon-item">
                    <div class="icon">
                        <i class="far fa-object-group fs-5"></i>
                    </div>
        
                    <span class="text" id="sc-room-area"></span>
                </div>
                <div class="icon-item">
                    <div class="icon">
                        <i class="far fa-id-card fs-5"></i>
                    </div>
        
                    <span class="text" id="sc-room-min-max-person"></span>
                </div>
                <div class="icon-item">
                    <div class="icon">
                        <i class="fas fa-bed fs-5"></i>
                    </div>
        
                    <span class="text" id="sc-room-no-of-bed"></span>
                </div>
                <div class="icon-item">
                    <div class="icon">
                        <i class="fas fa-bath fs-5"></i>
                    </div>
        
                    <span class="text" id="sc-room-no-of-bath"></span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="room-rate">
                <div class="float-lg-end float-sm-start">
                    <h3 class="rate-amount"
                        id="sc-room-rate">
                        
                    </h3>
                    <small class="fw-bold float-lg-end float-sm-start">
                        per night
                    </small>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <div class="room-description"
        id="sc-room-details">
        
    </div>

    <div class="room-amenities">

        <h4 class="fw-bold sc-text-primary-color">
            Room Amenities
        </h4>

        <div class="row mt-3"
            id="sc-room-amenities">
            
        </div>
    </div>

    <div class="room-gallery"
        id="sc-room-gallery">

        {{-- <div id="roomGallery" class="carousel slide carousel-fade" data-bs-ride="true">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#roomGallery" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#roomGallery" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#roomGallery" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/images/rooms/room-1.jpg') }}" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/rooms/room-2.jpg') }}" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/rooms/room-3.jpg') }}" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#roomGallery" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#roomGallery" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
        </div> --}}
    </div>
</div>