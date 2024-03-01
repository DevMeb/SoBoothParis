import "./bootstrap";

import { createApp } from "vue";

import Navbar from "@/Navbar.vue";
import ImageHeader from "@/ImageHeader.vue";
import ContentSection from "@/ContentSection.vue";
import Footer from "@/Footer.vue";
import CardBornes from "@/CardBornes.vue"
import CardBornes2 from "@/CardBornes2.vue"
import TableAdmin from "@/TableAdmin.vue"
import TableLocalité from "@/TableLocalité.vue"
import FormArticle from '@/FormArticle.vue'
import FormLocalité from '@/FormLocalité.vue'

import ErrorAlert from '@/ErrorAlert.vue'
import SidebarAdmin from '@/SidebarAdmin.vue'
import SuccessAlert from '@/SuccessAlert.vue'
import ConfirmationDialog from '@/ConfirmationDialog.vue'
import Login from '@/Login.vue'

import List from '@/List.vue'

import SelectImage from '@/SelectImage.vue'

const app = createApp({});

app.component("navbar", Navbar);
app.component("image-header", ImageHeader);
app.component("content-section", ContentSection);
app.component("footer-component", Footer);
app.component("card-bornes", CardBornes);
app.component("card-bornes2", CardBornes2);
app.component("table-admin", TableAdmin);
app.component("table-localité", TableLocalité);

app.component("form-article", FormArticle);
app.component("form-localité", FormLocalité);
app.component("error-alert", ErrorAlert);
app.component("sidebar-admin", SidebarAdmin);
app.component("success-alert", SuccessAlert);
app.component("confirmation-dialog", ConfirmationDialog);
app.component("login", Login);
app.component("list", List);

app.component("select-image", SelectImage);


app.mount("#app");