import { Request } from './request';
import { ENV } from './env';

export const Http = {
    get: (url, method = 'GET') =>
        Request(url, method)
            .then((response) =>
            {
                if (ENV.APP_DEBUG) console.log(response);
                return response;
            })
            .catch((error) =>
            {
                if (ENV.APP_DEBUG) console.log(error.data);
                return error.data;
            }),

    post: (url, data, method = 'POST') =>
        Request(url, method, data)
            .then((response) =>
            {
                if (ENV.APP_DEBUG) console.log(response);
                return response;
            })
            .catch((error) =>
            {
                if (ENV.APP_DEBUG) console.log(error.data);
                return error.data;
            }),

    put: (url, data, method = 'PUT') =>
        Request(url, method, data)
            .then((response) =>
            {
                if (ENV.APP_DEBUG) console.log(response);
                return response;
            })
            .catch((error) =>
            {
                if (ENV.APP_DEBUG) console.log(error.data);
                return error.data;
            }),

    delete: (url, data, method = 'DELETE') =>
        Request(url, method, data)
            .then((response) =>
            {
                if (ENV.APP_DEBUG) console.log(response);
                return response;
            })
            .catch((error) =>
            {
                if (ENV.APP_DEBUG) console.log(error.data);
                return error.data;
            }),
};
