import axios from "axios";

let Api = axios.create({
    baseURL: '/api/',
    withCredentials: true,
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json"
    }
});

Api.interceptors.response.use(
    response => {
        return response;
    },
    error => {
        if (error.response.status === 401) {
            if (error.config.url !== '/login') {
                window.location.href = '/auth';
            }
        }
        return Promise.reject(error);
    }
);

export default Api;