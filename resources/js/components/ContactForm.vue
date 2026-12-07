<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';

const form = reactive({
    name: '',
    email: '',
    subject: '',
    message: ''
});

const isLoading = ref(false);
const errorMessage = ref('');
const successMessage = ref('');
const errors = reactive({});

const submitForm = async () => {
    isLoading.value = true;
    errorMessage.value = '';
    successMessage.value = '';
    // Limpiar errores previos
    errors.name = errors.email = errors.subject = errors.message = '';

    try {
        const response = await axios.post('/contact', form);
        
        if (response.data.success) {
            successMessage.value = response.data.message;
            // Limpiar el formulario tras el éxito
            form.name = '';
            form.email = '';
            form.subject = '';
            form.message = '';
        }
    } catch (error) {
        if (error.response && error.response.status === 422) {
            // Capturar errores de validación de Laravel
            const validationErrors = error.response.data.errors;
            if (validationErrors.name) errors.name = validationErrors.name[0];
            if (validationErrors.email) errors.email = validationErrors.email[0];
            if (validationErrors.subject) errors.subject = validationErrors.subject[0];
            if (validationErrors.message) errors.message = validationErrors.message[0];
            
            errorMessage.value = 'Por favor, corrige los errores en el formulario.';
        } else {
            errorMessage.value = 'Ocurrió un error al enviar el mensaje. Intenta de nuevo.';
        }
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
    <form @submit.prevent="submitForm" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
        <div class="row gy-4">
            <div class="col-md-6">
                <label for="name-field" class="pb-2">Tu Nombre</label>
                <input type="text" v-model="form.name" id="name-field" class="form-control" :class="{ 'is-invalid': errors.name }" required>
                <div class="invalid-feedback" v-if="errors.name">{{ errors.name }}</div>
            </div>
            
            <div class="col-md-6">
                <label for="email-field" class="pb-2">Tu Correo</label>
                <input type="email" v-model="form.email" id="email-field" class="form-control" :class="{ 'is-invalid': errors.email }" required>
                <div class="invalid-feedback" v-if="errors.email">{{ errors.email }}</div>
            </div>
            
            <div class="col-md-12">
                <label for="subject-field" class="pb-2">Asunto</label>
                <input type="text" v-model="form.subject" id="subject-field" class="form-control" :class="{ 'is-invalid': errors.subject }" required>
                <div class="invalid-feedback" v-if="errors.subject">{{ errors.subject }}</div>
            </div>
            
            <div class="col-md-12">
                <label for="message-field" class="pb-2">Mensaje</label>
                <textarea v-model="form.message" rows="10" id="message-field" class="form-control" :class="{ 'is-invalid': errors.message }" required></textarea>
                <div class="invalid-feedback" v-if="errors.message">{{ errors.message }}</div>
            </div>
            
            <div class="col-md-12 text-center">
                <div class="loading" v-if="isLoading">Enviando...</div>
                <div class="error-message" v-if="errorMessage">{{ errorMessage }}</div>
                <div class="sent-message" v-if="successMessage">{{ successMessage }}</div>
                <button type="submit" :disabled="isLoading">
                    {{ isLoading ? 'Enviando...' : 'Enviar Mensaje' }}
                </button>
            </div>
        </div>
    </form>
</template>

<style scoped>
/* Estilos para que coincidan con los mensajes de la plantilla Bethany */
.loading, .error-message, .sent-message {
    display: none;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 4px;
    font-weight: 500;
}
.loading { display: block; color: #007bff; }
.error-message { display: block; background: #ed3c0d; color: white; }
.sent-message { display: block; background: #18d26e; color: white; }

.form-control.is-invalid {
    border-color: #ed3c0d;
}
.form-control.is-invalid:focus {
    box-shadow: 0 0 0 0.2rem rgba(237, 60, 13, 0.25);
}
.invalid-feedback {
    display: block;
    color: #ed3c0d;
    font-size: 0.875em;
    margin-top: 0.25rem;
}
</style>