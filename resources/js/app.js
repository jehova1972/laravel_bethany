import { createApp } from 'vue';
import { DarkLoginForm, DarkRegisterForm, NeoTokyoGrid } from 'jehova-components-login';

const app = createApp({});

app.component('dark-login-form', DarkLoginForm);
app.component('dark-register-form', DarkRegisterForm);
app.component('neo-tokyo-grid', NeoTokyoGrid);

document.querySelectorAll('.vue-app').forEach(element => {
    app.mount(element);
});
