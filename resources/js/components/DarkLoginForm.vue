<!--
  From Uiverse.io by mahiatlinux - https://uiverse.io/mahiatlinux/thin-elephant-70
  MIT License, Copyright (c) JohnnyCSilva (João Silva), mahiatlinux (Maheswar Kumar)
-->
<script setup lang="ts">
import { ref, computed } from 'vue';

const email = ref('');
const password = ref('');
const rememberMe = ref(false);
const showPassword = ref(false);
const isLoading = ref(false);

// Estados de interacción (para saber si el usuario ya tocó el campo)
const emailTouched = ref(false);
const passwordTouched = ref(false);

const emit = defineEmits<{
  (e: 'submit', payload: { email: string; password: string; rememberMe: boolean }): void;
  (e: 'forgot-password'): void;
  (e: 'sign-up'): void;
  (e: 'social-login', provider: 'google' | 'apple'): void;
}>();

// Validaciones
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const isEmailValid = computed(() => emailRegex.test(email.value));
const emailError = computed(() => {
  if (!emailTouched.value) return '';
  if (!email.value) return 'El correo es obligatorio';
  if (!isEmailValid.value) return 'Introduce un correo válido';
  return '';
});

const isPasswordValid = computed(() => password.value.length >= 6);
const passwordError = computed(() => {
  if (!passwordTouched.value) return '';
  if (!password.value) return 'La contraseña es obligatoria';
  if (password.value.length < 6) return 'La contraseña debe tener al menos 6 caracteres';
  return '';
});

// Fortaleza de la contraseña
const passwordStrength = computed(() => {
  const pwd = password.value;
  if (pwd.length === 0) return 0;
  
  let score = 0;
  if (pwd.length >= 6) score++;
  if (pwd.length >= 10) score++;
  if (/[A-Z]/.test(pwd)) score++;
  if (/[0-9]/.test(pwd)) score++;
  if (/[^A-Za-z0-9]/.test(pwd)) score++;
  
  return score;
});

const passwordStrengthText = computed(() => {
  const strength = passwordStrength.value;
  if (strength === 0) return '';
  if (strength <= 2) return 'Débil';
  if (strength <= 3) return 'Media';
  return 'Fuerte';
});

const passwordStrengthColor = computed(() => {
  const strength = passwordStrength.value;
  if (strength <= 1) return '#ff4444';
  if (strength <= 3) return '#ffbb33';
  return '#00C851';
});

// Validación general del formulario
const isFormValid = computed(() => isEmailValid.value && isPasswordValid.value);

const handleSubmit = async () => {
  // Marcar todos los campos como tocados para mostrar errores si los hay
  emailTouched.value = true;
  passwordTouched.value = true;
  
  if (!isFormValid.value) return;
  
  isLoading.value = true;
  
  // Simular una petición a la API
  setTimeout(() => {
    emit('submit', {
      email: email.value,
      password: password.value,
      rememberMe: rememberMe.value,
    });
    isLoading.value = false;
  }, 1500);
};
</script>

<template>
  <form class="form" @submit.prevent="handleSubmit">
    <div class="flex-column">
      <label>Correo electrónico </label>
    </div>
    <div class="inputForm" :class="{ 'input-error': emailError }">
      <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
        <g id="Layer_3" data-name="Layer 3">
          <path
            d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"
          ></path>
        </g>
      </svg>
      <input 
        v-model="email"
        @blur="emailTouched = true"
        type="email" 
        class="input" 
        placeholder="Introduce tu correo" 
      />
      <svg 
        v-if="email && isEmailValid" 
        class="check-icon"
        height="20" 
        viewBox="0 0 24 24" 
        width="20" 
        xmlns="http://www.w3.org/2000/svg"
      >
        <path fill="#00C851" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"></path>
      </svg>
    </div>
    <span class="error-message" v-if="emailError">{{ emailError }}</span>

    <div class="flex-column">
      <label>Contraseña </label>
    </div>
    <div class="inputForm" :class="{ 'input-error': passwordError }">
      <svg height="20" viewBox="-64 0 512 512" width="20" xmlns="http://www.w3.org/2000/svg">
        <path
          d="m336 512h-288c-26.453125 0-48-21.523438-48-48v-224c0-26.476562 21.546875-48 48-48h288c26.453125 0 48 21.523438 48 48v224c0 26.476562-21.546875 48-48 48zm-288-288c-8.8125 0-16 7.167969-16 16v224c0 8.832031 7.1875 16 16 16h288c8.8125 0 16-7.167969 16-16v-224c0-8.832031-7.1875-16-16-16zm0 0"
        ></path>
        <path
          d="m304 224c-8.832031 0-16-7.167969-16-16v-80c0-52.929688-43.070312-96-96-96s-96 43.070312-96 96v80c0 8.832031-7.167969 16-16 16s-16-7.167969-16-16v-80c0-70.59375 57.40625-128 128-128s128 57.40625 128 128v80c0 8.832031-7.167969 16-16 16zm0 0"
        ></path>
      </svg>
      <input 
        v-model="password"
        @blur="passwordTouched = true"
        :type="showPassword ? 'text' : 'password'" 
        class="input" 
        placeholder="Introduce tu contraseña" 
      />
      <svg 
        class="eye-icon" 
        @click="showPassword = !showPassword"
        height="20" 
        viewBox="0 0 24 24" 
        width="20" 
        xmlns="http://www.w3.org/2000/svg"
      >
        <path v-if="!showPassword" fill="#aaa" d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"></path>
        <path v-else fill="#aaa" d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"></path>
      </svg>
    </div>
    
    <div v-if="password && passwordStrength > 0" class="password-strength">
      <div class="strength-bars">
        <div 
          class="strength-bar" 
          v-for="i in 5" 
          :key="i"
          :style="{ 
            backgroundColor: i <= passwordStrength ? passwordStrengthColor : '#333' 
          }"
        ></div>
      </div>
      <span class="strength-text" :style="{ color: passwordStrengthColor }">
        {{ passwordStrengthText }}
      </span>
    </div>
    
    <span class="error-message" v-if="passwordError">{{ passwordError }}</span>

    <div class="flex-row">
      <div>
        <input type="checkbox" id="remember" v-model="rememberMe" />
        <label for="remember">Recordarme </label>
      </div>
      <span class="span" @click="emit('forgot-password')">¿Olvidaste tu contraseña?</span>
    </div>
    
    <button 
      class="button-submit" 
      type="submit"
      :disabled="!isFormValid || isLoading"
      :class="{ 'loading': isLoading }"
    >
      <span v-if="!isLoading">Iniciar sesión</span>
      <span v-else class="spinner"></span>
    </button>
    
    <p class="p">¿No tienes una cuenta? <span class="span" @click="emit('sign-up')">Regístrate</span></p>
    <p class="p line">O continúa con</p>

    <div class="flex-row">
      <button type="button" class="btn google" @click="emit('social-login', 'google')">
        <svg
          version="1.1"
          width="20"
          id="Layer_1"
          xmlns="http://www.w3.org/2000/svg"
          xmlns:xlink="http://www.w3.org/1999/xlink"
          x="0px"
          y="0px"
          viewBox="0 0 512 512"
          style="enable-background:new 0 0 512 512;"
          xml:space="preserve"
        >
          <path
            style="fill:#FBBB00;"
            d="M113.47,309.408L95.648,375.94l-65.139,1.378C11.042,341.211,0,299.9,0,256
	c0-42.451,10.324-82.483,28.624-117.732h0.014l57.992,10.632l25.404,57.644c-5.317,15.501-8.215,32.141-8.215,49.456
	C103.821,274.792,107.225,292.797,113.47,309.408z"
          ></path>
          <path
            style="fill:#518EF8;"
            d="M507.527,208.176C510.467,223.662,512,239.655,512,256c0,18.328-1.927,36.206-5.598,53.451
	c-12.462,58.683-45.025,109.925-90.134,146.187l-0.014-0.014l-73.044-3.727l-10.338-64.535
	c29.932-17.554,53.324-45.025,65.646-77.911h-136.89V208.176h138.887L507.527,208.176L507.527,208.176z"
          ></path>
          <path
            style="fill:#28B446;"
            d="M416.253,455.624l0.014,0.014C372.396,490.901,316.666,512,256,512
	c-97.491,0-182.252-54.491-225.491-134.681l82.961-67.91c21.619,57.698,77.278,98.771,142.53,98.771
	c28.047,0,54.323-7.582,76.87-20.818L416.253,455.624z"
          ></path>
          <path
            style="fill:#F14336;"
            d="M419.404,58.936l-82.933,67.896c-23.335-14.586-50.919-23.012-80.471-23.012
	c-66.729,0-123.429,42.957-143.965,102.724l-83.397-68.276h-0.014C71.23,56.123,157.06,0,256,0
	C318.115,0,375.068,22.126,419.404,58.936z"
          ></path>
        </svg>
        Google
      </button>
      <button type="button" class="btn apple" @click="emit('social-login', 'apple')">
        <svg
          version="1.1"
          height="20"
          width="20"
          id="Capa_1"
          xmlns="http://www.w3.org/2000/svg"
          xmlns:xlink="http://www.w3.org/1999/xlink"
          x="0px"
          y="0px"
          viewBox="0 0 22.773 22.773"
          style="enable-background:new 0 0 22.773 22.773;"
          xml:space="preserve"
        >
          <g>
            <g>
              <path
                d="M15.769,0c0.053,0,0.106,0,0.162,0c0.13,1.606-0.483,2.806-1.228,3.675c-0.731,0.863-1.732,1.7-3.351,1.573 c-0.108-1.583,0.506-2.694,1.25-3.561C13.292,0.879,14.557,0.16,15.769,0z"
              ></path>
              <path
                d="M20.67,16.716c0,0.016,0,0.03,0,0.045c-0.455,1.378-1.104,2.559-1.896,3.655c-0.723,0.995-1.609,2.334-3.191,2.334 c-1.367,0-2.275-0.879-3.676-0.903c-1.482-0.024-2.297,0.735-3.652,0.926c-0.155,0-0.31,0-0.462,0 c-0.995-0.144-1.798-0.932-2.383-1.642c-1.725-2.098-3.058-4.808-3.306-8.276c0-0.34,0-0.679,0-1.019 c0.105-2.482,1.311-4.5,2.914-5.478c0.846-0.52,2.009-0.963,3.304-0.765c0.555,0.086,1.122,0.276,1.619,0.464 c0.471,0.181,1.06,0.502,1.618,0.485c0.378-0.011,0.754-0.208,1.135-0.347c1.116-0.403,2.21-0.865,3.652-0.648 c1.733,0.262,2.963,1.032,3.723,2.22c-1.466,0.933-2.625,2.339-2.427,4.74C17.818,14.688,19.086,15.964,20.67,16.716z"
              ></path>
            </g>
          </g>
        </svg>
        Apple
      </button>
    </div>
  </form>
</template>

<style scoped>
.form {
  display: flex;
  flex-direction: column;
  gap: 10px;
  background-color: #1f1f1f;
  padding: 30px;
  width: 450px;
  border-radius: 20px;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
    Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
}

::placeholder {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
    Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
  color: #aaa;
}

.form button {
  align-self: flex-end;
}

.flex-column > label {
  color: #f1f1f1;
  font-weight: 600;
}

.inputForm {
  border: 1.5px solid #333;
  border-radius: 10px;
  height: 50px;
  display: flex;
  align-items: center;
  padding-left: 10px;
  padding-right: 10px;
  transition: 0.2s ease-in-out;
  background-color: #2b2b2b;
  position: relative;
}

.inputForm.input-error {
  border: 1.5px solid #ff4444;
}

.input {
  margin-left: 10px;
  border-radius: 10px;
  border: none;
  width: 100%;
  height: 100%;
  background-color: #2b2b2b;
  color: #f1f1f1;
}

.input:focus {
  outline: none;
}

.inputForm:focus-within {
  border: 1.5px solid #2d79f3;
}

.inputForm.input-error:focus-within {
  border: 1.5px solid #ff4444;
}

.check-icon {
  cursor: pointer;
}

.eye-icon {
  cursor: pointer;
  margin-left: 10px;
  transition: 0.2s;
}

.eye-icon:hover {
  transform: scale(1.1);
}

.error-message {
  color: #ff4444;
  font-size: 12px;
  margin-top: 5px;
  margin-bottom: 5px;
  min-height: 16px;
}

.password-strength {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 5px;
  margin-bottom: 5px;
}

.strength-bars {
  display: flex;
  gap: 4px;
  flex: 1;
}

.strength-bar {
  height: 4px;
  flex: 1;
  border-radius: 2px;
  transition: 0.3s;
}

.strength-text {
  font-size: 12px;
  font-weight: 500;
  min-width: 60px;
}

.flex-row {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  justify-content: space-between;
}

.flex-row > div > label {
  font-size: 14px;
  color: #f1f1f1;
  font-weight: 400;
}

.span {
  font-size: 14px;
  margin-left: 5px;
  color: #2d79f3;
  font-weight: 500;
  cursor: pointer;
}

.button-submit {
  margin: 20px 0 10px 0;
  background-color: #2d79f3;
  border: none;
  color: white;
  font-size: 15px;
  font-weight: 500;
  border-radius: 10px;
  height: 50px;
  width: 100%;
  cursor: pointer;
  transition: 0.2s;
  position: relative;
  overflow: hidden;
}

.button-submit:hover:not(:disabled) {
  background-color: #1e5fd6;
}

.button-submit:disabled {
  background-color: #555;
  cursor: not-allowed;
  opacity: 0.6;
}

.button-submit.loading {
  background-color: #555;
}

.spinner {
  width: 20px;
  height: 20px;
  border: 3px solid rgba(255, 255, 255, 0.3);
  border-top-color: white;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.p {
  text-align: center;
  color: #f1f1f1;
  font-size: 14px;
  margin: 5px 0;
}

.p.line {
  border-bottom: 1px solid #444;
  line-height: 2rem;
}

.btn {
  margin-top: 10px;
  width: 100%;
  height: 50px;
  border-radius: 10px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: 500;
  gap: 10px;
  border: 1px solid #333;
  background-color: #2b2b2b;
  color: #f1f1f1;
  cursor: pointer;
  transition: 0.2s ease-in-out;
}

.btn:hover {
  border: 1px solid #2d79f3;
  background-color: #333;
}
</style>