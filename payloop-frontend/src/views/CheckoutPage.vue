<template>
  <div class="checkout-page">

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">
      <div class="container nav-content">

        <router-link to="/" class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </router-link>

        <router-link to="/pricing" class="back-link">
          ← Retour aux offres
        </router-link>

      </div>
    </header>

    <!-- ================= CHECKOUT ================= -->
    <main class="checkout-section">
      <div class="container checkout-container">

        <!-- LEFT : FORM -->
        <div class="checkout-form">

          <span class="badge">
            Finaliser votre abonnement
          </span>

          <h1>
            Créez votre espace<br />
            <span>entreprise.</span>
          </h1>

          <p class="intro">
            Renseignez les informations de votre entreprise
            pour créer votre compte et continuer vers le paiement.
          </p>

          <form @submit.prevent="continueToPayment">

            <!-- COMPANY -->
            <div class="form-group">
              <label for="companyName">
                Nom de l'entreprise <span>*</span>
              </label>

              <input
                id="companyName"
                v-model="companyName"
                type="text"
                placeholder="Ex : Atlas Fitness"
                required
              />
            </div>

            <!-- EMAIL -->
            <div class="form-group">
              <label for="email">
                Email professionnel <span>*</span>
              </label>

              <input
                id="email"
                v-model="email"
                type="email"
                placeholder="exemple@entreprise.ma"
                required
              />
            </div>

            <!-- PHONE -->
            <div class="form-group">
              <label for="phone">
                Numéro de téléphone <span>*</span>
              </label>

              <input
                id="phone"
                v-model="phone"
                type="tel"
                placeholder="06 XX XX XX XX"
                required
              />
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
              <label for="password">
                Mot de passe <span>*</span>
              </label>

              <input
                id="password"
                v-model="password"
                type="password"
                placeholder="••••••••"
                minlength="8"
                required
              />

              <small>Minimum 8 caractères</small>
            </div>

            <!-- PASSWORD CONFIRM -->
            <div class="form-group">
              <label for="passwordConfirmation">
                Confirmer le mot de passe <span>*</span>
              </label>

              <input
                id="passwordConfirmation"
                v-model="passwordConfirmation"
                type="password"
                placeholder="••••••••"
                minlength="8"
                required
              />
            </div>

            <!-- SUBMIT -->
            <button
              type="submit"
              class="payment-btn"
            >
              Continuer vers le paiement 
            </button>

          </form>

        </div>

        

      </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer>
      <div class="container footer-content">

        <router-link to="/" class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </router-link>

        <p>
          © 2026 PAYLOOP — Gestion simple des abonnements et paiements.
        </p>

      </div>
    </footer>

  </div>
</template>


<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/api/axios'

const route = useRoute()
const router = useRouter()

const plan  = route.query.plan || 'Starter'
const price = Number(route.query.price) || 99
const planId = Number(route.query.plan_id)

const companyName          = ref('')
const email                = ref('')
const phone                = ref('')
const password             = ref('')
const passwordConfirmation = ref('')

async function continueToPayment() {

  if (password.value.length < 8) {
    alert('Le mot de passe doit contenir au moins 8 caractères.')
    return
  }

  if (password.value !== passwordConfirmation.value) {
    alert('Les mots de passe ne correspondent pas.')
    return
  }

  if (!planId) {
    alert('Aucun plan sélectionné.')
    return
  }

  try {

    const response = await api.post('/register', {
      company_name: companyName.value,
      name:         companyName.value,
      email:        email.value,
      phone:        phone.value,
      password:     password.value,
      password_confirmation: passwordConfirmation.value,
      plan_id:      planId,
    })

    localStorage.setItem('token', response.data.token)

    const invoiceId = response.data.invoice.id

    router.push({
      path: '/payment',
      query: {
        plan:       plan,
        price:      price,
        invoice_id: invoiceId,
      }
    })

  } catch (error) {

    if (error.response?.status === 422) {
      const errors = error.response.data.errors
      let message = 'Les informations saisies sont invalides :\n'
      for (const key in errors) {
        message += `- ${errors[key][0]}\n`
      }
      alert(message)
    } else {
      alert(
        error.response?.data?.message ||
        'Une erreur est survenue. Veuillez réessayer.'
      )
    }
  }
}
</script>


<style scoped>

* { box-sizing: border-box; }

/* ================= PAGE ================= */

.checkout-page {
  min-height: 100vh;
  background:
    radial-gradient(
      circle at 50% 0%,
      rgba(124, 58, 237, 0.08),
      transparent 40%
    ),
    radial-gradient(
      circle at 20% 80%,
      rgba(139, 92, 246, 0.05),
      transparent 30%
    ),
    #faf9ff;
  color: #172033;
  display: flex;
  flex-direction: column;
}

.container {
  width: min(1150px, 92%);
  margin: auto;
}


/* ================= NAVBAR ================= */

.navbar {
  height: 76px;
  background: rgba(255, 255, 255, 0.96);
  border-bottom: 1px solid #eeeeee;
  backdrop-filter: blur(10px);
  flex-shrink: 0;
}

.nav-content {
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #172033;
  text-decoration: none;
  font-size: 22px;
  font-weight: 800;
  letter-spacing: -0.8px;
}

.logo-icon {
  width: 34px;
  height: 34px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  border-radius: 9px;
  font-size: 18px;
  font-weight: 800;
  box-shadow: 0 6px 18px rgba(124, 58, 237, 0.22);
}

.back-link {
  color: #6b7280;
  text-decoration: none;
  font-size: 14px;
  transition: 0.2s;
}

.back-link:hover {
  color: #7c3aed;
}


/* ================= CHECKOUT (CENTRÉ) ================= */

.checkout-section {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 60px 0;
}

.checkout-container {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
}


/* ================= FORM ================= */

.checkout-form {
  background: white;
  border: 1px solid #e9e7ef;
  border-radius: 16px;
  padding: 40px;

  /* ✅ Centré */
  width: 100%;
  max-width: 560px;

  box-shadow: 0 20px 50px rgba(124, 58, 237, 0.08);
}

.badge {
  display: inline-block;
  padding: 7px 14px;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 30px;
  color: #7c3aed;
  font-size: 13px;
  font-weight: 600;
}

.checkout-form h1 {
  margin: 20px 0 0;
  font-size: 34px;
  letter-spacing: -1px;
  color: #172033;
  line-height: 1.15;
}

.checkout-form h1 span {
  color: #7c3aed;
}

.intro {
  margin-top: 15px;
  color: #6b7280;
  line-height: 1.6;
  font-size: 15px;
}

form {
  margin-top: 35px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #374151;
}

.form-group label span {
  color: #7c3aed;
}

.form-group input {
  width: 100%;
  padding: 13px 14px;
  border: 1px solid #e5e7eb;
  border-radius: 9px;
  outline: none;
  font-size: 14px;
  font-family: inherit;
  color: #172033;
  background: white;
  transition: 0.2s;
}

.form-group input::placeholder {
  color: #b0b5bf;
}

.form-group input:focus {
  border-color: #a78bfa;
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08);
}

.form-group small {
  display: block;
  margin-top: 6px;
  color: #9ca3af;
  font-size: 12px;
}

.payment-btn {
  width: 100%;
  margin-top: 10px;
  padding: 15px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  color: white;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  box-shadow: 0 8px 22px rgba(124, 58, 237, 0.22);
  transition: 0.2s;
}

.payment-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 12px 30px rgba(124, 58, 237, 0.30);
}


/* ================= FOOTER ================= */

footer {
  border-top: 1px solid #eeeeee;
  background: white;
  padding: 25px 0;
  flex-shrink: 0;
}

.footer-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.footer-content p {
  color: #9ca3af;
  font-size: 13px;
}


/* ================= RESPONSIVE ================= */

@media (max-width: 600px) {

  .checkout-section {
    padding: 30px 0;
  }

  .checkout-form {
    padding: 25px;
  }

  .checkout-form h1 {
    font-size: 26px;
  }

  .footer-content {
    flex-direction: column;
    gap: 15px;
    text-align: center;
  }
}

</style>