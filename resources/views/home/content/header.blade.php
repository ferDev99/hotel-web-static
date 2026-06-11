<!-- header-banner -->
<section class="header-section">
    <div class="container p-4">
        <div class="row g-5 justify-content-center align-items-center">
            <!-- this is booking form -->
            <div class="col-md-4 order-md-2 booking-form">
                <div class="card rounded-0 border-0">
                    <div class="card-body sc-body-bg-primary p-4">
                        <!-- This is booking form check availability -->
                        <form action="" class="mt-4 mb-4">
                            <div class="text-center sc-text-light-color">
                                <span>CHOOSE DATE TO SEARCH</span>
                                <h3>BOOK YOUR STAY</h3>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                    <label for="" class="form-label sc-text-light-color">
                                        <span>Check In</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="checkIn"
                                        class="form-control rounded-0"
                                    />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                    <label for="" class="form-label sc-text-light-color">
                                        <span>Check Out</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="checkOut"
                                        class="form-control rounded-0"
                                    />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                    <label for="" class="form-label sc-text-light-color">
                                        <span>Rooms</span>
                                    </label>
                                    <input
                                        type="number"
                                        id="checkRoom"
                                        class="form-control rounded-0"
                                        value="1"
                                        min="1"
                                        max="5"
                                    />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="" class="form-label sc-text-light-color">
                                        <span>Adults</span>
                                    </label>
                                    <input
                                        type="number"
                                        id="guestAdult"
                                        class="form-control rounded-0"
                                        value="1"
                                        min="1"
                                        max="5"
                                    />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="" class="form-label sc-text-light-color">
                                        <span>Children</span>
                                    </label>
                                    <input
                                        type="number"
                                        id="guestChildren"
                                        class="form-control rounded-0"
                                        value="0"
                                        min="1"
                                        max="5"
                                    />
                                    </div>
                                </div>
                                <div class="d-grid gap-2 mt-4">
                                    <a
                                        type="button"
                                        class="sc-btn sc-btn-secondary"
                                        href="{{ url('/checkout') }}">
                                        Check Availability
                                    </a>
                                </div>
                            </div>
                        </form>
                        <!-- booking form availability ends -->
                    </div>
                </div>
            </div>
            <!-- booking form ends -->
            <div class="col-md-8 order-md-1 caption-banner">
                <div class="sc-text-light-color">
                    <span>Best place to stay</span>
                    <h2>This is a perfect place for your family.</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                        Tempore maiores assumenda quasi consequatur, velit a libero
                        dicta illum soluta voluptatibus nesciunt, aliquid distinctio
                        esse dignissimos impedit totam nemo quam. Nulla!
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
  <!-- header-banner ends -->