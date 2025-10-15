import "./bootstrap";
import Alpine from "alpinejs";
import TomSelect from "tom-select";
import focus from "@alpinejs/focus";
import "tom-select/dist/css/tom-select.css";

window.Alpine = Alpine;
window.TomSelect = TomSelect;

Alpine.plugin(focus);
Alpine.start();
