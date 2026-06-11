import $ from 'jquery';

import { ENV } from '../../services';

import { Dater, Text, LocalStore } from '../../utils';


class ViewController
{
    constructor()
    {
        
    }

    async init()
    {
        let rooms = require('../../rooms.json');

        let featuredRooms = rooms.filter(room => room.is_featured == 1);

        featuredRooms.forEach(room => {
            this.buildRoom(room);
        });
    }

    buildRoom(room)
    {
        
        let image = $('<img />').addClass('img-fluid')
                                .attr('src', `${ENV.APP_URL}/${room.photo}`)
                                .attr('width', '100%')
                                .attr('alt', `${room.name} | ${ENV.HOTEL_NAME}`);


        

        let titleH3 = $('<h3 />').text(room.name);

        let descriptionSpan = $('<span />').text(room.description);

        

        let viewDetailsAnchor = $('<a />').addClass('sc-btn sc-btn-secondary')
                                            .attr('href', `${ENV.APP_URL}/rooms/${room.slug.display}`)
                                            .text('View Details');

        let viewDetailsDiv =  $('<div />').addClass('mt-3 mb-5');

            viewDetailsDiv.append(viewDetailsAnchor);


        let detailsDiv = $('<div />').addClass('sc-text-light-color mt-3');

            detailsDiv.append(titleH3);
            detailsDiv.append(descriptionSpan);
            detailsDiv.append(viewDetailsDiv);

        let column = $('<div />').addClass('col-md-4')
                                .attr('data-aos', 'fade-up')
                                .attr('data-aos-duration', '1000')
                                .attr('data-aos-once', true);

            column.append(image);
            column.append(detailsDiv);

        $('#sc-featured-rooms').prepend(column);
    }
}

const module = new ViewController();

module.init();