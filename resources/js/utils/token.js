import axios from 'axios';
import { ENV } from '../services';
import { Cookie } from './cookie';
import { Dater } from './date';

export const Token = {
    get: () =>
    {
        const accessToken = Cookie.get(ENV.ACCESS_TOKEN);

        return accessToken;
    },

    set: (data) =>
    {
        if (data.access_token && data.refresh_token)
        {
            Cookie.set(ENV.ACCESS_TOKEN, data.access_token, Dater.secToDays(data.expires_in));
            Cookie.set(ENV.REFRESH_TOKEN, data.refresh_token, Dater.secToDays(data.expires_in));

            axios.defaults.headers.common.Authorization = `${data.token_type} ${data.access_token}`;
        }
    },

    destroy: () =>
    {
        Cookie.delete(ENV.ACCESS_TOKEN);
        Cookie.delete(ENV.REFRESH_TOKEN);
        delete axios.defaults.headers.common.Authorization;
    },
};
