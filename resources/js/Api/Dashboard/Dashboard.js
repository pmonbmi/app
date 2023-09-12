import Api from "../Api";
import Csrf from "../Csrf";

export default {
    getDashboard(tp, date) {
        return Api.get("/dashboard/dashboard", { params: { tp: tp, date: date } })
    },
};