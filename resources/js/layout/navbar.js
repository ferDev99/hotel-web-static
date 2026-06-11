import $ from 'jquery';

import { LocalStore } from '../utils';

class NavbarController
{
    constructor()
    {
        this.bookedRooms = [];
    }

    async init()
    {
        let bookedRoomStorage = LocalStore.get('sc-booked-rooms');

        this.bookedRooms = bookedRoomStorage !== null ? JSON.parse(bookedRoomStorage) : [];

        if (this.bookedRooms.length)
        {
            $('#sc-navbar-book').removeClass('sc-hidden');

            $('#sc-navbar-book-count').text(this.bookedRooms.length);

            $('#sc-navbar-book-empty').addClass('sc-hidden');
        }
    }
}

const module = new NavbarController();

module.init();