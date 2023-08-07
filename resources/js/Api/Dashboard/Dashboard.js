import Api from "../Api";
import Csrf from "../Csrf";

export default {
    getDashboard() {
        return Api.get("/dashboard/dashboard")
    },
};