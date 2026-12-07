import { createApp } from 'vue';
import { DarkLoginForm, DarkRegisterForm, NeoTokyoGrid } from 'jehova-components-login';
import ContactForm from './components/ContactForm.vue';

const app = createApp({
    setup() {
        // Funciones seguras para navegar
        const goToHome = () => { window.location.href = '/'; };
        const goToLogin = () => { window.location.href = '/login'; };
        const goToRegister = () => { window.location.href = '/register'; };

        return { goToHome, goToLogin, goToRegister };
    }
});

app.component('dark-login-form', DarkLoginForm);
app.component('dark-register-form', DarkRegisterForm);
app.component('neo-tokyo-grid', NeoTokyoGrid);
app.component('contact-form', ContactForm);

document.querySelectorAll('.vue-app').forEach(element => {
    app.mount(element);
});
