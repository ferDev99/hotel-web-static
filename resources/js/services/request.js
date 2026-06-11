import axios from 'axios';
import { Token } from '../utils';
import { ENV } from './env';

/* Handles response from API resource */
axios.interceptors.response.use(
    response => response,
    (error) =>
    {
        if (!error.response)
        {
            if (ENV.NODE_ENV == 'development') console.log('Network Error.');

            console.log({
                title: 'Something went wrong.',
                message: 'Please try again later.'
            });

            return false;
        }
        
        const errorResponse = error.response;

        return errorResponse;
    }
);

export function Request(url, method, data = [])
{
    let URI = `${ENV.API_URL}/`;
        URI += `${ENV.API_VERSION}`;
        URI += url;

    if (Token.get()) axios.defaults.headers.common.Authorization = `Bearer ${Token.get()}`;

    return axios({
        url: URI,
        method,
        data,
    });
}