import Api from "../Api";
import Csrf from "../Csrf";

export default {
    getDashboard(tp, date, pm, status_select) {
        return Api.get("/dashboard/dashboard", { params: { tp: tp, date: date, pm: pm, status: status_select } })
    },
};