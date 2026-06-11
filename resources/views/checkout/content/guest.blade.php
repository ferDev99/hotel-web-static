<div class="guest-section">

    <div class="container">
        <h4 class="sc-text-primary-color fw-bold">
            Billing
        </h4>

        <div class="row mt-3">
            <div class="col-lg-6">
                <p>
                    Total:
                </p>
            </div>
            <div class="col-lg-6">
                <div class="float-end">
                    <h4 class="sc-text-primary-color sc-regular-font fw-bold"
                        id="sc-checkout-bill-amount">
                        
                    </h4>
                </div>
                
            </div>
        </div>
    </div>

    <div class="container mt-3">

        <h6 class="sc-text-primary-color fw-bold">
            Kindly fill-out Guest Information
        </h6>

        <form id="sc-guest-form">
            <div class="row g-3 mt-2">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="sc-guest-form-full-name" class="form-label">
                            <span>Full Name</span>
                        </label>
                        <input
                            type="text"
                            required="true"
                            id="sc-guest-form-full-name"
                            class="form-control shadow-none rounded-0 border border-subtle"
                            placeholder="ex. JUAN DELA CRUZ"
                        />
                        <small class="text-danger fw-bold">
                            <span id="sc-guest-form-full-name-error-message"></span>
                        </small>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="sc-guest-form-contact-no" class="form-label">
                            <span>Contact #</span>
                        </label>
                        <input
                            type="text"
                            required="true"
                            id="sc-guest-form-contact-no"
                            class="form-control shadow-none rounded-0 border border-subtle"
                            placeholder="ex. 09XX XXX XXXX"
                        />
                        <small class="text-danger fw-bold">
                            <span id="sc-guest-form-contact-no-error-message"></span>
                        </small>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="sc-guest-form-contact-no" class="form-label">
                            <span>E-mail</span>
                        </label>
                        <input
                            type="email"
                            required="true"
                            id="sc-guest-form-email"
                            class="form-control shadow-none rounded-0 border border-subtle"
                            placeholder="ex. juan.delacruz@gmail.com"
                        />
                        <small class="text-danger fw-bold">
                            <span id="sc-guest-form-email-error-message"></span>
                        </small>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="sc-guest-form-contact-no" class="form-label">
                            <span>Other Remarks</span>
                        </label>

                        <textarea
                            id="sc-guest-form-remarks"
                            class="form-control shadow-none rounded-0 border border-subtle"
                            cols="30"
                            rows="2"
                            placeholder="any remarks here">
                        </textarea>

                        <small class="text-danger fw-bold">
                            <span id="sc-guest-form-remarks-error-message"></span>
                        </small>
                    </div>
                </div>
            </div>
    
            <div class="sc-hidden text-center mt-5" id="sc-guest-form-loader">
                <div class="sc-loader sc-loader-small mb-2"></div>
            </div>
    
            <div class="mt-1">
                <small class="text-danger fw-bold">
                    <span id="sc-guest-form-error-message"></span>
                </small>
            </div>
    
            <div class="d-grid gap-2 mt-5"
                id="sc-guest-form-button">
                <button
                    type="submit"
                    class="sc-btn sc-btn-primary">
                    Submit
                </button>
            </div>

            <div class="text-center mt-3 sc-hidden"
                id="sc-guest-form-200">
                <a href="/">
                    Back to Home
                </a>
            </div>
        </form>

    </div>
    
    
</div>