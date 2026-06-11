import $ from 'jquery';

import { ENV } from '../../services';

import { Dater, Text, LocalStore } from '../../utils';


class ListController
{
    constructor()
    {
        
    }

    async init()
    {
        let rooms = require('../../rooms.json');

        rooms.forEach(room => {
            this.buildRoom(room);
        });
    }

    buildRoom(room)
    {
        
        let carouselIndicatorsDiv = $('<div />').addClass('carousel-indicators');

        for(let i = 0; i <= room.other_photos.length-1; i++)
        {
            let carouselIndicatorButton = $('<button />').addClass(i == 0 ? 'active':'')
                                                        .attr('type', 'button')
                                                        .attr('data-bs-target', `#carousel-${room.slug.code}`)
                                                        .attr('data-bs-slide-to', i);
            carouselIndicatorsDiv.append(carouselIndicatorButton);
        }

        let carouseInnerDiv = $('<div />').addClass('carousel-inner');

        for(let i = 0; i <= room.other_photos.length-1; i++)
        {
            let carouselItemDiv = $('<div />').addClass(`carousel-item ${i == 0 ? 'active':''}`);
        
            let carouselItemImage = $('<img />').addClass('d-block w-100')
                                            .attr('src', `${ENV.APP_URL}/${room.other_photos[i]}`)
                                            .attr('alt', `${room.slug.display}-photo-${i}`);

            carouselItemDiv.append(carouselItemImage);

            carouseInnerDiv.append(carouselItemDiv);
        }

        let carouselControlPrevButton = $('<button />').addClass('carousel-control-prev')
                                                        .attr('type', 'button')
                                                        .attr('data-bs-target', `#carousel-${room.slug.code}`)
                                                        .attr('data-bs-slide', 'prev');

        let carouselPrevIconSpan = $('<span />').addClass('carousel-control-prev-icon');
        let carouselPrevTextSpan = $('<span />').addClass('visually-hidden')
                                                .text('Previous'); 

        carouselControlPrevButton.append(carouselPrevIconSpan);
        carouselControlPrevButton.append(carouselPrevTextSpan);

        let carouselControlNextButton = $('<button />').addClass('carousel-control-next')
                                                        .attr('type', 'button')
                                                        .attr('data-bs-target', `#carousel-${room.slug.code}`)
                                                        .attr('data-bs-slide', 'next');

        let carouselNextIconSpan = $('<span />').addClass('carousel-control-next-icon');
        let carouselNextTextSpan = $('<span />').addClass('visually-hidden')
                                                .text('Next'); 

        carouselControlNextButton.append(carouselNextIconSpan);
        carouselControlNextButton.append(carouselNextTextSpan);

        let carouselDiv = $('<div />').addClass('carousel slide carousel-fade')
                                        .attr('id', `carousel-${room.slug.code}`)
                                        .attr('data-bs-ride', true);

        carouselDiv.append(carouselIndicatorsDiv);
        carouselDiv.append(carouseInnerDiv);
        carouselDiv.append(carouselControlPrevButton);
        carouselDiv.append(carouselControlNextButton);

        let columnPhotos = $('<div />').addClass('col-lg-6');

        columnPhotos.append(carouselDiv);

        

        let titleH3 = $('<h3 />').addClass('sc-text-primary-color')
                                .text(room.name);

        let sizeIconI = $('<i />').addClass('far fa-object-group fs-5');

        let sizeIconDiv = $('<div />').addClass('icon');

            sizeIconDiv.append(sizeIconI);

        let sizeTextSpan = $('<span />').addClass('text')
                                        .text(room.room_area);


        let sizeIconItemDiv = $('<div />').addClass('icon-item');

            sizeIconItemDiv.append(sizeIconDiv);
            sizeIconItemDiv.append(sizeTextSpan);

        
        let personIconI = $('<i />').addClass('far fa-id-card fs-5');

        let personIconDiv = $('<div />').addClass('icon');

            personIconDiv.append(personIconI);

        let personTextSpan = $('<span />').addClass('text')
                                        .text(`${room.min_no_of_person} - ${room.max_no_of_person} guests`);


        let personIconItemDiv = $('<div />').addClass('icon-item');

            personIconItemDiv.append(personIconDiv);
            personIconItemDiv.append(personTextSpan);


        let bedIconI = $('<i />').addClass('far fa-bed fs-5');

        let bedIconDiv = $('<div />').addClass('icon');

            bedIconDiv.append(bedIconI);

        let bedTextSpan = $('<span />').addClass('text')
                                        .text(`${room.no_of_bed} ${room.no_of_bed > 1 ? 'beds':'bed'}`);


        let bedIconItemDiv = $('<div />').addClass('icon-item');

            bedIconItemDiv.append(bedIconDiv);
            bedIconItemDiv.append(bedTextSpan);

        
        let bathIconI = $('<i />').addClass('far fa-bath fs-5');

        let bathIconDiv = $('<div />').addClass('icon');

            bathIconDiv.append(bathIconI);

        let bathTextSpan = $('<span />').addClass('text')
                                        .text(`${room.no_of_bath} ${room.no_of_bath > 1 ? 'baths':'bath'}`);


        let bathIconItemDiv = $('<div />').addClass('icon-item');

            bathIconItemDiv.append(bathIconDiv);
            bathIconItemDiv.append(bathTextSpan);

        let roomIconsDiv = $('<div />').addClass('room-icons');

            roomIconsDiv.append(sizeIconItemDiv);
            roomIconsDiv.append(personIconItemDiv);
            roomIconsDiv.append(bedIconItemDiv);
            roomIconsDiv.append(bathIconItemDiv);


        let roomDescriptionDiv = $('<div />').addClass('room-description').html(room.details);


        let rateLabelSmall = $('<small />').addClass('rate-label').text('Room Rate:');

        let rateAmountH5 = $('<h5 />').addClass('rate-amount').text(Text.currency(room.room_rate));

        let roomRateDiv = $('<div />').addClass('room-rate');

            roomRateDiv.append(rateLabelSmall);
            roomRateDiv.append(rateAmountH5);


        let viewDetailsAnchor = $('<a />').addClass('sc-btn sc-btn-primary')
                                            .attr('type', 'button')
                                            .attr('href', `${ENV.APP_URL}/rooms/${room.slug.display}`)
                                            .text('View Details');

        let viewDetailsDiv = $('<div />').addClass('mt-3');

            viewDetailsDiv.append(viewDetailsAnchor);

        
        let boxContentDiv = $('<div />').addClass('box-content');

            boxContentDiv.append(titleH3);
            boxContentDiv.append(roomIconsDiv);
            boxContentDiv.append(roomDescriptionDiv);
            boxContentDiv.append(roomRateDiv);
            boxContentDiv.append(viewDetailsDiv);


        let columnDetails = $('<div />').addClass('col-lg-6');

            columnDetails.append(boxContentDiv);

        let rowDiv = $('<div />').addClass('row g-0 box-wrapper mt-3')
                                .attr('data-aos', 'fade-up')
                                .attr('data-aos-duration', '1000')
                                .attr('data-aos-once', true);

            rowDiv.append(columnPhotos);
            rowDiv.append(columnDetails);

        $('#sc-rooms').prepend(rowDiv);
    }
}

const module = new ListController();

module.init();