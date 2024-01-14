import Api from "../Api";
import Csrf from "../Csrf";

export default {
    getDashboard(tp, date, pm) {
        return Api.get("/dashboard/dashboard", { params: { tp: tp, date: date, pm: pm } })
    },
};