import { createApp } from "vue";
import { DarkLoginForm, NeoTokyoGrid } from "jehova-components-login";

// Crear la aplicación Vue
const app = createApp({});

// Registrar componentes globalmente
app.component("dark-login-form", DarkLoginForm);
app.component("neo-tokyo-grid", NeoTokyoGrid);

// Montar en elementos con la clase 'vue-app'
document.querySelectorAll(".vue-app").forEach((element) => {
    app.mount(element);
});
