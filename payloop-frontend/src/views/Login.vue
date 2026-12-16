<template>
  <div class="login-page">

    <!-- =========================
         NAVBAR
    ========================== -->
    <nav class="navbar">

      <div
        class="logo"
        @click="goHome"
      >
        <span class="logo-icon">
          P
        </span>

        <span class="logo-text">
          PAYLOOP
        </span>
      </div>


      <button
        class="back-btn"
        type="button"
        @click="goHome"
      >
        ← Retour à l'accueil
      </button>

    </nav>


    <!-- =========================
         MAIN
    ========================== -->
    <main class="login-container">

      <div class="login-card">

        <!-- =========================
             HEADER
        ========================== -->
        <div class="login-header">

          <!-- NEW ICON -->
          <div class="login-icon">

            <svg
              width="28"
              height="28"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
            >

              <rect
                x="5"
                y="10"
                width="14"
                height="11"
                rx="2"
              />

              <path
                d="M8 10V7a4 4 0 0 1 8 0v3"
              />

              <circle
                cx="12"
                cy="15.5"
                r="1"
              />

              <path
                d="M12 16.5v2"
              />

            </svg>

          </div>


          <!-- BADGE -->
          <span class="badge">
            Espace entreprise
          </span>


          <h1>
            Bienvenue sur PAYLOOP
          </h1>


          <p>
            Connectez-vous à votre espace entreprise pour gérer
            vos clients, abonnements, factures et paiements.
          </p>

        </div>


        <!-- =========================
             LOGIN FORM
        ========================== -->
        <form @submit.prevent="login">

          <!-- EMAIL -->
          <div class="form-group">

            <label for="email">
              Email professionnel
            </label>

            <div class="input-wrapper">

              <svg
                class="input-icon"
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
              >

                <rect
                  x="3"
                  y="5"
                  width="18"
                  height="14"
                  rx="2"
                />

                <path d="m3 7 9 6 9-6" />

              </svg>


              <input
                id="email"
                v-model="email"
                type="email"
                placeholder="exemple@entreprise.ma"
                autocomplete="email"
                required
              />

            </div>

          </div>


          <!-- PASSWORD -->
          <div class="form-group">

            <div class="label-row">

              <label for="password">
                Mot de passe
              </label>


              <button
                type="button"
                class="forgot-btn"
                @click="forgotPassword"
              >
                Mot de passe oublié ?
              </button>

            </div>


            <div class="password-wrapper">

              <svg
                class="input-icon password-icon"
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
              >

                <rect
                  x="4"
                  y="10"
                  width="16"
                  height="10"
                  rx="2"
                />

                <path
                  d="M8 10V7a4 4 0 0 1 8 0v3"
                />

              </svg>


              <input
                id="password"
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="••••••••"
                autocomplete="current-password"
                required
              />


              <button
                type="button"
                class="show-password"
                @click="showPassword = !showPassword"
              >

                <svg
                  v-if="!showPassword"
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >

                  <path
                    d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"
                  />

                  <circle
                    cx="12"
                    cy="12"
                    r="2.5"
                  />

                </svg>


                <svg
                  v-else
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >

                  <path
                    d="M3 3l18 18"
                  />

                  <path
                    d="M10.6 10.6a2 2 0 0 0 2.8 2.8"
                  />

                  <path
                    d="M9.9 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a18.2 18.2 0 0 1-3.1 3.8"
                  />

                  <path
                    d="M6.6 6.6C3.7 8.5 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4-.8"
                  />

                </svg>

              </button>

            </div>

          </div>


          <!-- =========================
               ERROR
          ========================== -->
          <div
            v-if="errorMessage"
            class="error-message"
          >

            <svg
              width="17"
              height="17"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >

              <circle
                cx="12"
                cy="12"
                r="9"
              />

              <path d="M12 8v4" />

              <path d="M12 16h.01" />

            </svg>

            <span>
              {{ errorMessage }}
            </span>

          </div>


          <!-- =========================
               LOGIN BUTTON
          ========================== -->
          <button
            type="submit"
            class="login-btn"
            :disabled="loading"
          >

            <span v-if="loading">
              Connexion...
            </span>

            <span
              v-else
              class="login-btn-content"
            >

              Se connecter

              <span class="arrow">
                →
              </span>

            </span>

          </button>

        </form>


        <!-- =========================
             REGISTER
        ========================== -->
        <div class="register-section">

          <span>
            Vous n'avez pas encore de compte ?
          </span>


          <button
            type="button"
            class="register-btn"
            @click="goToPricing"
          >
            Créer mon compte
          </button>

        </div>


        <!-- =========================
             SECURITY
        ========================== -->
        <div class="security-info">

          <div class="security-icon">

            <svg
              width="15"
              height="15"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
            >

              <rect
                x="5"
                y="10"
                width="14"
                height="10"
                rx="2"
              />

              <path
                d="M8 10V7a4 4 0 0 1 8 0v3"
              />

            </svg>

          </div>


          <p>
            Connexion sécurisée · Vos données sont protégées
          </p>

        </div>

      </div>

    </main>

  </div>
</template>


<script setup>

import { ref } from 'vue'

import { useRouter } from 'vue-router'

import api from '../api/axios'


/* =====================================================
   ROUTER
===================================================== */

const router = useRouter()


/* =====================================================
   FORM
===================================================== */

const email = ref('')

const password = ref('')

const showPassword = ref(false)

const loading = ref(false)

const errorMessage = ref('')


/* =====================================================
   LOGIN
===================================================== */

async function login() {

  errorMessage.value = ''


  if (
    !email.value.trim() ||
    !password.value
  ) {

    errorMessage.value =
      'Veuillez remplir tous les champs.'

    return

  }


  loading.value = true


  try {

    const res = await api.post('/login', {

      email: email.value.trim(),

      password: password.value,

    })


    console.log(
      'Login response:',
      res.data
    )


    if (!res.data.token) {

      errorMessage.value =
        'Le serveur n’a pas retourné de token d’authentification.'

      return

    }


    localStorage.setItem(
      'token',
      res.data.token
    )


    if (res.data.user) {

      localStorage.setItem(
        'user',
        JSON.stringify(res.data.user)
      )

    }


    console.log(
      'Logged in user:',
      res.data.user
    )


    router.push('/dashboard')


  } catch (error) {

    console.error(
      'Login error:',
      error
    )


    if (error.response) {

      const status =
        error.response.status


      if (status === 401) {

        errorMessage.value =
          'Email ou mot de passe incorrect.'

      }

      else if (status === 403) {

        errorMessage.value =
          'Votre compte n’est pas autorisé à accéder à la plateforme.'

      }

      else if (status === 422) {

        errorMessage.value =
          'Veuillez vérifier les informations saisies.'

      }

      else if (status >= 500) {

        errorMessage.value =
          'Une erreur est survenue sur le serveur. Veuillez réessayer.'

      }

      else {

        errorMessage.value =
          'Impossible de se connecter. Veuillez réessayer.'

      }

    }

    else {

      errorMessage.value =
        'Impossible de contacter le serveur Laravel.'

    }

  }

  finally {

    loading.value = false

  }

}


/* =====================================================
   FORGOT PASSWORD
===================================================== */

function forgotPassword() {

  alert(
    'La fonctionnalité de récupération du mot de passe sera ajoutée prochainement.'
  )

}


/* =====================================================
   PRICING
===================================================== */

function goToPricing() {

  router.push('/pricing')

}


/* =====================================================
   HOME
===================================================== */

function goHome() {

  router.push('/')

}

</script>


<style scoped>

/* =====================================================
   GLOBAL
===================================================== */

* {
  box-sizing: border-box;
}


.login-page {

  min-height: 100vh;

  background: #ffffff;

  color: #172033;

}


/* =====================================================
   NAVBAR
   Même style que Payment.vue
===================================================== */

.navbar {

  height: 72px;

  padding: 0 30px;

  background: #ffffff;

  border-bottom: 1px solid #eeeeee;

  display: flex;

  align-items: center;

  justify-content: space-between;

}


.logo {

  display: flex;

  align-items: center;

  gap: 10px;

  cursor: pointer;

  font-size: 20px;

  font-weight: 800;

  color: #172033;

}


.logo-icon {

  width: 36px;

  height: 36px;

  display: flex;

  align-items: center;

  justify-content: center;

  border-radius: 10px;

  background: #7c3aed;

  color: #ffffff;

  font-size: 17px;

  font-weight: 800;

}


.logo-text {

  letter-spacing: 0.5px;

}


.back-btn {

  border: none;

  background: transparent;

  color: #475569;

  font-size: 14px;

  font-weight: 600;

  cursor: pointer;

  transition: 0.2s;

}


.back-btn:hover {

  color: #7c3aed;

}


/* =====================================================
   MAIN
===================================================== */

.login-container {

  min-height: calc(100vh - 72px);

  display: flex;

  align-items: center;

  justify-content: center;

  padding: 55px 20px;

  background:
    radial-gradient(
      circle at 10% 20%,
      rgba(124, 58, 237, 0.06),
      transparent 30%
    ),
    radial-gradient(
      circle at 90% 80%,
      rgba(139, 92, 246, 0.07),
      transparent 30%
    ),
    #ffffff;

}


/* =====================================================
   CARD
===================================================== */

.login-card {

  width: 100%;

  max-width: 480px;

  padding: 42px;

  background: #ffffff;

  border: 1px solid #eeeeee;

  border-radius: 18px;

  box-shadow:
    0 20px 60px
    rgba(0, 0, 0, 0.08);

}


/* =====================================================
   HEADER
===================================================== */

.login-header {

  text-align: center;

  margin-bottom: 32px;

}


/* =====================================================
   NEW LOGIN ICON
===================================================== */

.login-icon {

  width: 64px;

  height: 64px;

  margin: 0 auto 17px;

  display: flex;

  align-items: center;

  justify-content: center;

  border-radius: 17px;

  background:
    linear-gradient(
      135deg,
      #7c3aed,
      #8b5cf6
    );

  color: #ffffff;

  box-shadow:
    0 10px 25px
    rgba(124, 58, 237, 0.22);

}


.login-icon svg {

  display: block;

}


/* =====================================================
   BADGE
===================================================== */

.badge {

  display: inline-flex;

  align-items: center;

  padding: 6px 12px;

  margin-bottom: 14px;

  border-radius: 20px;

  background: #f5f0ff;

  color: #7c3aed;

  font-size: 12px;

  font-weight: 700;

}


/* =====================================================
   TITLE
===================================================== */

.login-header h1 {

  margin: 0 0 12px;

  font-size: 28px;

  line-height: 1.2;

  font-weight: 750;

  color: #172033;

}


.login-header p {

  margin: 0;

  color: #64748b;

  font-size: 14px;

  line-height: 1.7;

}


/* =====================================================
   FORM
===================================================== */

.form-group {

  margin-bottom: 21px;

}


.form-group label {

  display: block;

  margin-bottom: 8px;

  color: #334155;

  font-size: 13px;

  font-weight: 700;

}


.label-row {

  display: flex;

  align-items: center;

  justify-content: space-between;

  gap: 10px;

}


.forgot-btn {

  padding: 0;

  border: none;

  background: transparent;

  color: #8b5cf6;

  font-size: 12px;

  font-weight: 600;

  cursor: pointer;

}


.forgot-btn:hover {

  text-decoration: underline;

}


/* =====================================================
   INPUT WRAPPER
===================================================== */

.input-wrapper,
.password-wrapper {

  position: relative;

}


.input-wrapper input,
.password-wrapper input {

  width: 100%;

  height: 45px;

  padding: 0 14px 0 43px;

  border: 1px solid #d9d3e8;

  border-radius: 8px;

  outline: none;

  background: #ffffff;

  color: #172033;

  font-size: 14px;

  transition:
    border-color 0.2s,
    box-shadow 0.2s;

}


.password-wrapper input {

  padding-right: 48px;

}


.input-wrapper input:focus,
.password-wrapper input:focus {

  border-color: #8b5cf6;

  box-shadow:
    0 0 0 3px
    rgba(139, 92, 246, 0.10);

}


.input-wrapper input::placeholder,
.password-wrapper input::placeholder {

  color: #a1a1aa;

}


/* =====================================================
   INPUT ICON
===================================================== */

.input-icon {

  position: absolute;

  left: 14px;

  top: 50%;

  transform: translateY(-50%);

  color: #94a3b8;

  pointer-events: none;

}


.password-icon {

  left: 14px;

}


/* =====================================================
   SHOW PASSWORD
===================================================== */

.show-password {

  position: absolute;

  right: 12px;

  top: 50%;

  transform: translateY(-50%);

  width: 30px;

  height: 30px;

  padding: 0;

  border: none;

  background: transparent;

  color: #64748b;

  display: flex;

  align-items: center;

  justify-content: center;

  cursor: pointer;

}


.show-password:hover {

  color: #7c3aed;

}


/* =====================================================
   ERROR
===================================================== */

.error-message {

  display: flex;

  align-items: flex-start;

  gap: 9px;

  margin-bottom: 18px;

  padding: 12px 13px;

  border-radius: 8px;

  background: #fff5f5;

  border: 1px solid #ffdede;

  color: #c0392b;

  font-size: 13px;

  line-height: 1.5;

}


.error-message svg {

  flex-shrink: 0;

  margin-top: 1px;

}


/* =====================================================
   LOGIN BUTTON
   Même violet que Payment
===================================================== */

.login-btn {

  width: 100%;

  height: 45px;

  border: none;

  border-radius: 8px;

  background:
    linear-gradient(
      90deg,
      #9147ff,
      #8b3df0
    );

  color: #ffffff;

  font-size: 14px;

  font-weight: 700;

  cursor: pointer;

  box-shadow:
    0 8px 20px
    rgba(124, 58, 237, 0.25);

  transition:
    transform 0.2s,
    box-shadow 0.2s;

}


.login-btn:hover:not(:disabled) {

  transform: translateY(-1px);

  box-shadow:
    0 10px 25px
    rgba(124, 58, 237, 0.35);

}


.login-btn:active:not(:disabled) {

  transform: translateY(0);

}


.login-btn:disabled {

  opacity: 0.65;

  cursor: not-allowed;

}


.login-btn-content {

  display: flex;

  align-items: center;

  justify-content: center;

  gap: 9px;

}


.arrow {

  font-size: 18px;

  line-height: 1;

}


/* =====================================================
   REGISTER
===================================================== */

.register-section {

  margin-top: 25px;

  padding-top: 22px;

  border-top: 1px solid #eeeeee;

  text-align: center;

  font-size: 13px;

  color: #64748b;

}


.register-btn {

  margin-left: 5px;

  padding: 0;

  border: none;

  background: transparent;

  color: #8b5cf6;

  font-size: 13px;

  font-weight: 700;

  cursor: pointer;

}


.register-btn:hover {

  text-decoration: underline;

}


/* =====================================================
   SECURITY
===================================================== */

.security-info {

  display: flex;

  align-items: center;

  justify-content: center;

  gap: 8px;

  margin-top: 23px;

  color: #94a3b8;

  font-size: 11px;

  text-align: center;

}


.security-info p {

  margin: 0;

}


.security-icon {

  width: 23px;

  height: 23px;

  display: flex;

  align-items: center;

  justify-content: center;

  border-radius: 6px;

  background: #f5f0ff;

  color: #8b5cf6;

  flex-shrink: 0;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 600px) {

  .navbar {

    height: 65px;

    padding: 0 18px;

  }


  .logo {

    font-size: 17px;

  }


  .logo-icon {

    width: 32px;

    height: 32px;

    border-radius: 9px;

  }


  .back-btn {

    font-size: 12px;

  }


  .login-container {

    min-height: calc(100vh - 65px);

    padding: 30px 15px;

  }


  .login-card {

    padding: 30px 22px;

    border-radius: 15px;

  }


  .login-icon {

    width: 58px;

    height: 58px;

    border-radius: 15px;

  }


  .login-header h1 {

    font-size: 24px;

  }


  .login-header p {

    font-size: 13px;

  }


  .label-row {

    align-items: flex-start;

  }

}

</style>