<section class="book-section">
    <form id="sc-book-form">
        <div class="container p-4">

            <h4 class="sc-text-primary-color fw-bold">
                Book Your Stay
            </h4>

            <input type="hidden" id="sc-book-form-slug" value="{{ $slug }}">

            <div class="row g-3 mt-2">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="sc-book-form-check-in-date" class="form-label">
                            <span>Check In</span>
                        </label>
                        <input
                            type="date"
                            id="sc-book-form-check-in-date"
                            class="form-control shadow-none rounded-0 border border-subtle"
                        />
                        <small class="text-danger fw-bold">
                            <span id="sc-book-form-check-in-date-error-message"></span>
                        </small>
                    </div>
                </div>
                <div class="col-md-12">
                        <div class="form-group">
                            <label for="sc-book-form-check-out-date" class="form-label">
                                <span>Check Out</span>
                                </label>
                            <input
                                type="date"
                                id="sc-book-form-check-out-date"
                                class="form-control shadow-none rounded-0 border border-subtle"
                            />
                            <small class="text-danger fw-bold">
                                <span id="sc-book-form-check-out-date-error-message"></span>
                            </small>
                        </div>
                </div>
                <div class="col-md-12">
                        <div class="form-group">
                            <label for="sc-book-form-no-of-room" class="form-label">
                                <span>Rooms</span>
                            </label>
                            <input
                                type="number"
                                id="sc-book-form-no-of-room"
                                class="form-control shadow-none rounded-0 border border-subtle"
                                value="1"
                                min="1"
                                max="5"
                            />
                            <small class="text-danger fw-bold">
                                <span id="sc-book-form-no-of-room-error-message"></span>
                            </small>
                        </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="sc-book-form-no-of-adult" class="form-label">
                            <span>Adult</span>
                        </label>
                        <input
                            type="number"
                            id="sc-book-form-no-of-adult"
                            class="form-control shadow-none rounded-0 border border-subtle"
                            value="1"
                            min="1"
                        />
                        <small class="text-danger fw-bold">
                            <span id="sc-book-form-no-of-adult-error-message"></span>
                        </small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="sc-book-form-no-of-children" class="form-label">
                            <span>Child</span>
                        </label>
                        <input
                            type="number"
                            id="sc-book-form-no-of-children"
                            class="form-control shadow-none rounded-0 border border-subtle"
                            value="0"
                            min="0"
                        />

                        <small class="text-danger fw-bold">
                            <span id="sc-book-form-no-of-children-error-message"></span>
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="mt-3 sc-text-primary-color">
                <div class="row">
                    <div class="col-lg-6">
                        <p class="fs-5 fw-bold">Total:</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="float-end">
                            <p class="fs-5 fw-bold" id="sc-book-form-total"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sc-hidden text-center mt-3" id="sc-book-form-loader">
                <div class="sc-loader sc-loader-small mb-2"></div>
            </div>

            <div class="text-center mt-1 sc-hidden"
                id="sc-book-form-error">
                <small class="text-danger fw-bold">
                    <span id="sc-book-form-error-message"></span>
                </small>

                <div class="mt-3">
                    <a href="/checkout" class="sc-btn sc-btn-primary">
                        Checkout Now
                    </a>
                </div>

                <div class="mt-3">
                    <a href="/rooms" class="sc-btn sc-btn-secondary">
                        Check More Rooms
                    </a>
                </div>
            </div>

            <div class="d-grid gap-2 mt-3"
                id="sc-book-form-button">
                <button
                    type="submit"
                    class="sc-btn sc-btn-primary">
                    Add to Booking
                </button>
            </div>

            <div class="text-center mt-3 sc-hidden"
                id="sc-book-form-200">

                <div class="mt-3">
                    <a href="/checkout" class="sc-btn sc-btn-primary">
                        Checkout Now
                    </a>
                </div>

                <div class="mt-3">
                    <a href="/rooms" class="sc-btn sc-btn-secondary">
                        Check More Rooms
                    </a>
                </div>
            </div>
        </div>
    </form>
</section>
