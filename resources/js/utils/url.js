export const Url = {

    get: (format) => {

        let url = '';

        switch(format)
        {
            case 'protocol/host':
                url = `${window.location.protocol}/${window.location.host}`;
            break;

            case 'host':
                url = window.location.host;
            break;

            default:
                url = window.location.host;
            break;
        }

        return url;
    }
};
