import $ from 'jquery';

import { ENV } from '../../services';

import { Dater, Text, LocalStore } from '../../utils';


class ViewController
{
    constructor()
    {
        this.room = {};
    }

    async init()
    {
        let slug = $('#sc-room-slug').val();

        let rooms = require('../../rooms.json');

        let checking = rooms.find(row => row.slug.display == slug);

        if (checking)
        {
            this.room = checking;

            this.buildMeta();

            this.buildHeader();

            this.buildDetails();

            this.buildAmenities();

            this.buildGallery();
        }
        
        $('#sc-book-form-check-in-date').val(Dater.rawToday());
        $('#sc-book-form-check-out-date').val(Dater.addDays(1, Dater.rawToday()));
        $('#sc-book-form-no-of-overnight').val(1);
        $('#sc-book-form-no-of-room').val(1);
        $('#sc-book-form-no-of-adult').val(1);
        $('#sc-book-form-no-of-children').val(1);
    }

    buildMeta()
    {
        $('title').text(`${this.room.name} | ${ENV.HOTEL_NAME}`);

        $('link[ref=canonical]').attr('href', `${ENV.APP_URL}/rooms/${this.room.slug.display}`);
        $('meta[name=description]').attr('content', this.room.description);

        $('meta[property="fb:app_id"]').attr('content', ENV.FB_APP_ID);
        $('meta[property="og:locale"]').attr('content', ENV.FB_LOCALE);
        $('meta[property="og:site_name"]').attr('content', ENV.FB_USERNAME);
        $('meta[property="og:title"]').attr('content', `${this.room.name} | ${ENV.HOTEL_NAME}`);
        $('meta[property="og:description"]').attr('content', this.room.description);
        $('meta[property="og:url"]').attr('content', `${ENV.APP_URL}/rooms/${this.room.slug.display}`);
        $('meta[property="og:image"]').attr('content', `${window.location.origin}/${this.room.photo}`);
        $('meta[property="og:image:alt"]').attr('content', ENV.HOTEL_TAGLINE);
        $('meta[property="og:image:width"]').attr('content', 1920);
        $('meta[property="og:image:height"]').attr('content', 780);

        $('meta[property="twitter:site"]').attr('content', ENV.TW_USERNAME);
        $('meta[property="twitter:card"]').attr('content', ENV.TW_CARD);
        $('meta[property="twitter:title"]').attr('content', `${this.room.name} | ${ENV.HOTEL_NAME}`);
        $('meta[property="twitter:description"]').attr('content', this.room.description);
        $('meta[property="twitter:url"]').attr('content', `${ENV.APP_URL}/rooms/${this.room.slug.display}`);
        $('meta[property="twitter:image"]').attr('content', `${window.location.origin}/${this.room.photo}`);
        $('meta[property="twitter:image:alt"]').attr('content', ENV.HOTEL_TAGLINE);

    }

    buildTitle(data)
    {
        $('title').text(`${data.display_name} | Vantagehunt`);
    }

    buildHeader()
    {
        $('#sc-room-header-image').attr('src', `${window.location.origin}/${this.room.photo}`)
                                    .attr('alt', `${this.room.name}`);
    }

    buildDetails()
    {
        $('#sc-room-name').text(this.room.name);
        $('#sc-room-area').text(`${this.room.room_area}`);
        $('#sc-room-min-max-person').text(`${this.room.min_no_of_person} - ${this.room.max_no_of_person} guest`);
        $('#sc-room-no-of-bed').text(`${this.room.no_of_bed} bed`);
        $('#sc-room-no-of-bath').text(`${this.room.no_of_bath} bath`);

        $('#sc-room-rate').text(Text.currency(this.room.room_rate));
        $('#sc-room-details').html(this.room.details);
    }

    buildAmenities()
    {
        let column = $('<div />').addClass('col-lg-6');
        
        this.room.amenities.forEach(amenity => {

            let icon = $('<i />').addClass('fas fa-check');
            let iconSpan = $('<span />').html(icon);
            let boxIcon = $('<div />').addClass('box-icon').html(iconSpan);

            let contentParagraph = $('<p />').text(amenity.name);
            let boxContent = $('<div />').addClass('box-content');
                boxContent.html(contentParagraph);
            
            let boxWrapper = $('<div />').addClass('box-wrapper');
                boxWrapper.html(boxIcon);
                boxWrapper.append(boxContent);

            column.append(boxWrapper);
        });

        $('#sc-room-amenities').html(column);
    }

    buildGallery()
    {
        let image = $('<img />').attr('src', `${window.location.origin}/${this.room.photo}`)
                                .attr('class', 'img-fluid');

        $('#sc-room-gallery').html(image);
    }

    async submit()
    {
        $('#sc-book-form-error-message').text('');

        $('#sc-book-form-check-in-date').removeClass('border-danger-subtle');
        $('#sc-book-form-check-in-date-error-message').text('');

        $('#sc-book-form-check-out-date').removeClass('border-danger-subtle');
        $('#sc-book-form-check-out-date-error-message').text('');

        $('#sc-book-form-no-of-room').removeClass('border-danger-subtle');
        $('#sc-book-form-no-of-room-error-message').text('');

        $('#sc-book-form-no-of-adult').removeClass('border-danger-subtle');
        $('#sc-book-form-no-of-adult-error-message').text('');

        $('#sc-book-form-no-of-children').removeClass('border-danger-subtle');
        $('#sc-book-form-no-of-children-error-message').text('');

        $('#sc-book-form-loader').removeClass('sc-hidden');
        $('#sc-book-form-button').addClass('sc-hidden');

        let form = {
            room_check_in_date: $('#sc-book-form-check-in-date').val(),
            room_check_out_date: $('#sc-book-form-check-out-date').val(),
            room_no_of_room: $('#sc-book-form-no-of-room').val(),
            room_no_of_adult: $('#sc-book-form-no-of-adult').val(),
            room_no_of_children: $('#sc-book-form-no-of-children').val(),
            room_rate: this.room.room_rate,
            room: this.room,
            slug: $('#sc-book-form-slug').val(),
        }

        let bookedRoomStorage = LocalStore.get('sc-booked-rooms');

        let bookedRooms = bookedRoomStorage !== null ? JSON.parse(bookedRoomStorage) : [];
        
        let checking = bookedRooms.find(row => row.slug == form.slug);

        if (!checking)
        {
            bookedRooms.push(form);

            LocalStore.set('sc-booked-rooms', JSON.stringify(bookedRooms));

            setTimeout(() => {

                $('#sc-book-form-loader').addClass('sc-hidden');

                $('#sc-book-form-200').removeClass('sc-hidden')
                                    .prepend('<p class="sc-text-primary-color fw-bold">Selected room is now added to your list.</p>');

                $('#sc-navbar-book').removeClass('sc-hidden');

                $('#sc-navbar-book-count').text(bookedRooms.length);
    
                $('#sc-navbar-book-empty').addClass('sc-hidden');
            }, 3000);
        }
        else
        {
            setTimeout(() => {

                $('#sc-book-form-error').removeClass('sc-hidden');

                $('#sc-book-form-loader').addClass('sc-hidden');

                $('#sc-book-form-error-message').text(`${this.room.name} is already on your list.`);
            }, 3000);
        }
    }

    compute()
    {
        let roomRate = parseFloat(this.room.room_rate);
        let checkInDate = $('#sc-book-form-check-in-date').val();
        let checkOutDate = $('#sc-book-form-check-out-date').val();
        let noOfRoom = parseFloat($('#sc-book-form-no-of-room').val());
        let noOfNight = Dater.diffInDays(checkInDate, checkOutDate);

        let unitAmount = roomRate * noOfRoom;
            unitAmount *= noOfNight;

        $('#sc-book-form-total').text(Text.currency(unitAmount));
    }
}

const module = new ViewController();

module.init();

module.compute();

$('#sc-book-form-check-in-date').on('change', (event) => {

    let value = event.target.value;

    $('#sc-book-form-check-out-date').val(Dater.addDays(1, value));

    module.compute();
});

$('#sc-book-form-check-out-date').on('change', () => {

    module.compute();
});

$('#sc-book-form-no-of-room').on('change', () => {

    module.compute();
});

$('#sc-book-form').on('submit', (event) => {
    event.preventDefault();

    module.submit();
});
