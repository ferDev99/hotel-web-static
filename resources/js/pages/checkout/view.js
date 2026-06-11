import $ from 'jquery';

import { ENV, Http } from '../../services';

import { Text, LocalStore, Dater } from '../../utils';

class ViewController
{
    constructor()
    {
        this.bookedRooms = [];
    }

    async init()
    {
        $('#sc-guest-form-remarks').empty();

        let bookedRoomStorage = LocalStore.get('sc-booked-rooms');

        this.bookedRooms = bookedRoomStorage !== null ? JSON.parse(bookedRoomStorage) : [];

        this.buildRooms();

        this.buildBilling();

    }

    buildBilling()
    {
        let amount = 0;

        if (this.bookedRooms.length)
        {
            this.bookedRooms.forEach(book => {
                amount += parseFloat(book.room_rate) * parseInt(Dater.diffInDays(book.room_check_in_date, book.room_check_out_date));
            });
        }

        $('#sc-checkout-bill-amount').text(Text.currency(amount));
    }

    buildRooms()
    {
        $('#sc-checkout-rooms').empty();

        if (this.bookedRooms.length)
        {
            this.bookedRooms.forEach(book => {

                this.buildRoom(book);

            })
        }
        else
        {
            $('#sc-checkout-no-room').removeClass('sc-hidden');
            $('#sc-checkout-rooms').addClass('sc-hidden');
        }
    }

    buildRoom(book)
    {
        let image = $('<img />').addClass('img-fluid')
                                .attr('src',  `${window.location.origin}/${book.room.photo}`)
                                .attr('alt', `${book.room.name}`);
                                
        let columnLeft = $('<div />').addClass('col-lg-4')
                                    .html(image);

        let titleElement = $('<h4 />').addClass('sc-text-primary-color');
            titleElement.text(book.room.name);

        let checkInDate = Dater.format(book.room_check_in_date);
        let noOfNight = Dater.diffInDays(book.room_check_in_date, book.room_check_out_date);
        
        let spanCheckDates = $('<span />').addClass('fw-bold')
                                            .text(`${checkInDate} (${noOfNight} ${noOfNight > 1 ? 'nights':'night'})`);

        let checkInDateElement = $('<p />').text('Check-in: ').append(spanCheckDates);

        let noOfRoom = $('<span />').addClass('fw-bold')
                                    .text(`${book.room_no_of_room} ${parseInt(book.room_no_of_room) > 1 ? 'rooms':'room'}`);

        let noOfRoomElement = $('<p />').text('No. of Room: ').append(noOfRoom);

        let noOfPerson = $('<span />').addClass('fw-bold')
                                    .text(`
                                        ${book.room_no_of_adult} ${parseInt(book.room_no_of_adult) > 1 ? 'adults':'adult'}
                                        ${parseInt(book.room_no_children) > 0 ? 'and': ''}
                                        ${parseInt(book.room_no_of_children) > 0 ? book.room_no_of_children + ' children': ''}`);

        let noOfPersonElement = $('<p />').text('No. of Room: ').append(noOfPerson);

        let unitAmount = parseFloat(book.room_rate) * parseInt(Dater.diffInDays(book.room_check_in_date, book.room_check_out_date));

        let roomRateElement = $('<p />').addClass('rate-amount');
            roomRateElement.html(`Sub Total: ${Text.currency(unitAmount)}`);

        let roomRateDiv = $('<div />').addClass('room-rate');
            roomRateDiv.html(roomRateElement);

        let iconElement = $('<i />').addClass('fas fa-close');

        let anchorElement = $('<a />').addClass('text-danger sc-point');
            anchorElement.on('click', () => this.remove(book.room.slug.code))
            anchorElement.html(iconElement);

        let removeIconDiv = $('<div />').addClass('remove-icon');
            removeIconDiv.html(anchorElement);

        let boxWrapperElement = $('<div />').addClass('box-content');
            boxWrapperElement.html(titleElement);
            boxWrapperElement.append(checkInDateElement);
            boxWrapperElement.append(noOfRoomElement);
            boxWrapperElement.append(noOfPersonElement);
            boxWrapperElement.append(roomRateDiv);
            boxWrapperElement.append(removeIconDiv);

        let columnRight = $('<div />').addClass('col-lg-8');
            columnRight.html(boxWrapperElement);

        let row = $('<div />').addClass('row g-0');
            row.html(columnLeft);
            row.append(columnRight);

        let boxWrapper = $('<div />').addClass('box-wrapper mt-5 sc-animate sc-animate-fade-in');
            boxWrapper.html(row);


        $('#sc-checkout-rooms').append(boxWrapper);
            
    }

    remove(code)
    {
        let checkingIndex = this.bookedRooms.findIndex(row => row.room.slug.code == code);

        this.bookedRooms.splice(checkingIndex, 1);

        LocalStore.set('sc-booked-rooms', JSON.stringify(this.bookedRooms));

        this.buildRooms();

        this.buildBilling();

        if (this.bookedRooms.length)
        {
            $('#sc-navbar-book').removeClass('sc-hidden');

            $('#sc-navbar-book-count').text(this.bookedRooms.length);

            $('#sc-navbar-book-empty').addClass('sc-hidden');

            console.log('has bookings');
        }
        else
        {
            $('#sc-navbar-book').addClass('sc-hidden');

            $('#sc-navbar-book-count').text(0);

            $('#sc-navbar-book-empty').removeClass('sc-hidden');

            console.log('has empty');
        }

        
    }

    async submit()
    {
        $('#sc-guest-form-error-message').text('');

        $('#sc-guest-form-full-name').removeClass('border-danger-subtle');
        $('#sc-guest-form-full-name-error-message').text('');

        $('#sc-guest-form-contact-no').removeClass('border-danger-subtle');
        $('#sc-guest-form-contact-no-error-message').text('');

        $('#sc-guest-form-email').removeClass('border-danger-subtle');
        $('#sc-guest-form-email-error-message').text('');

        $('#sc-guest-form-remarks').removeClass('border-danger-subtle');
        $('#sc-guest-form-remarks-error-message').text('');

        $('#sc-guest-form-loader').removeClass('sc-hidden');
        $('#sc-guest-form-button').addClass('sc-hidden');

        let form = {
            guest_full_name: $('#sc-guest-form-full-name').val(),
            guest_contact_no: $('#sc-guest-form-contact-no').val(),
            guest_email: $('#sc-guest-form-email').val(),
            remarks: $('#sc-guest-form-remarks').val(),
            rooms: this.bookedRooms,
        }

        const response = await Http.post(
            `/checkout`,
            form
        );

        if (response.status == 200)
        {
            $('#sc-guest-form-loader').addClass('sc-hidden');

            $('#sc-guest-form-200').removeClass('sc-hidden')
                                    .prepend('<p class="sc-text-primary-color fw-bold">Thank you for booking with us! <br/> We will contact you regarding your booking immediately.</p>');

            jQuery('#sc-complete-modal').modal('show');

            LocalStore.set('sc-booked-rooms', JSON.stringify([]));

            $('#sc-navbar-book').addClass('sc-hidden');

            $('#sc-navbar-book-count').text(0);

            $('#sc-navbar-book-empty').removeClass('sc-hidden');
        }
        else if (response.status == 422)
        {
            $('#sc-guest-form-loader').addClass('sc-hidden');
            $('#sc-guest-form-button').removeClass('sc-hidden');

            let errors = response.data.errors;

            if (errors.hasOwnProperty('guest_full_name'))
            {
                $('#sc-guest-form-full-name').addClass('border-danger-subtle');
                $('#sc-guest-form-full-name-error-message').text(
                    errors.guest_full_name[0]
                );
            }

            if (errors.hasOwnProperty('guest_email'))
            {
                $('#sc-guest-form-email').addClass('border-danger-subtle');
                $('#sc-guest-form-email-error-message').text(
                    errors.email[0]
                );
            }

            if (errors.hasOwnProperty('guest_contact_no'))
            {
                $('#sc-guest-form-contact-no').addClass('border-danger-subtle');
                $('#sc-guest-form-contact-no-error-message').text(
                    errors.guest_contact_no[0]
                );
            }

            if (errors.hasOwnProperty('rooms'))
            {
                $('#sc-guest-form-rooms').addClass('border-danger-subtle');
                $('#sc-guest-form-rooms-error-message').text(
                    errors.rooms[0]
                );
            }
        }
        else if (response.status == 403)
        {
            $('#sc-guest-form-loader').addClass('sc-hidden');
            $('#sc-guest-form-error').removeClass('sc-hidden');
            $('#sc-guest-form-error-message').text(response.data.error.description);
        }
        else if (response.status == 404)
        {
            $('#sc-guest-form-loader').addClass('sc-hidden');
            $('#sc-guest-form-error').removeClass('sc-hidden');
            $('#sc-guest-form-error-message').text(response.data.error.description);
        }
        else
        {
            $('#sc-guest-form-loader').addClass('sc-hidden');
            $('#sc-guest-form-error').removeClass('sc-hidden');
            $('#sc-guest-form-error-message').text('Something went wrong. Please try to reload this page and try again.');
        }
    }
}

const module = new ViewController();

module.init();

$('#sc-guest-form').on('submit', (event) => {
    event.preventDefault();

    module.submit();
});