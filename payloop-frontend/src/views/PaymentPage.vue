<template>
  <div class="payment-page">

    <!-- =========================
         NAVBAR
    ========================== -->
    <nav class="navbar">
      <div class="nav-container">

        <div class="logo" @click="goHome">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </div>

        <button
          class="back-btn"
          type="button"
          @click="goBack"
        >
          ← Retour
        </button>

      </div>
    </nav>

    <!-- =========================
         MAIN
    ========================== -->
    <main class="payment-container">

      <div class="payment-layout">

        <!-- =====================================================
             LEFT : CREDIT CARD
        ====================================================== -->
        <section class="visual-section">

          <div class="visual-content">

            <div class="glow glow-1"></div>
            <div class="glow glow-2"></div>

            <!-- 3D CARD -->
            <div
              class="card-scene"
              :class="{ flipped: showCVV }"
            >

              <!-- FRONT -->
              <div class="bank-card card-front">

                <div class="card-top">

                  <div class="chip">
                    <span></span>
                    <span></span>
                    <span></span>
                  </div>

                  <div class="visa">
                    VISA
                  </div>

                </div>

                <div class="card-number">
                  {{ displayCardNumber }}
                </div>

                <div class="card-bottom">

                  <div class="holder-info">
                    <small>
                      CARD HOLDER
                    </small>

                    <div class="card-name">
                      {{ displayCardHolder }}
                    </div>
                  </div>

                  <div class="expiry-display">
                    <small>
                      VALID THRU
                    </small>

                    <span>
                      {{ displayExpiry }}
                    </span>
                  </div>

                </div>

              </div>

              <!-- BACK -->
              <div class="bank-card card-back-side">

                <div class="magnetic-strip"></div>

                <div class="cvv-area">

                  <span>
                    CVV
                  </span>

                  <div class="cvv-strip">
                    {{ displayCVV }}
                  </div>

                </div>

                <div class="back-text">
                  This card is property of PAYLOOP.
                </div>

              </div>

            </div>

          </div>

        </section>

        <!-- =====================================================
             RIGHT : PAYMENT
        ====================================================== -->
        <section class="payment-card">

          <!-- HEADER -->
          <div class="card-header">

            <div>
              <h2>
                Payment details
              </h2>

              <p>
                Choose your payment method
              </p>
            </div>

            <!-- QR -->
            <button
              type="button"
              class="qr-code-badge"
              @click="showQR = true"
            >
              <span>
                QR code
              </span>

              <QrcodeVue
                :value="qrValue"
                :size="30"
                level="M"
              />
            </button>

          </div>

          <!-- PAYMENT METHODS -->
          <div class="payment-methods-row">

            <!-- GOOGLE PAY -->
            <button
              type="button"
              class="method-btn"
              @click="selectPaymentMethod('Google Pay')"
            >
              <span class="google-icon">
                G
              </span>

              Google Pay
            </button>

            <!-- APPLE PAY -->
            <button
              type="button"
              class="method-btn"
              @click="selectPaymentMethod('Apple Pay')"
            >
              <span class="apple-icon">
                ●
              </span>

              Apple Pay
            </button>

            <!-- PAYPAL -->
            <button
              type="button"
              class="method-btn"
              @click="selectPaymentMethod('PayPal')"
            >
              <span class="paypal-icon">
                P
              </span>

              PayPal
            </button>

          </div>

          <!-- DIVIDER -->
          <div class="divider">
            <span>
              Or
            </span>
          </div>

          <!-- CARD NUMBER -->
          <div class="form-group">

            <label>
              Card Number
              <span class="required">*</span>
            </label>

            <div class="input-wrapper">

              <input
                type="text"
                v-model="cardNumber"
                maxlength="19"
                placeholder="5678 1234 5678 1267"
                autocomplete="cc-number"
                inputmode="numeric"
                @input="formatCardNumber"
              />

              <span class="input-icon">

                <svg
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <rect
                    x="3"
                    y="5"
                    width="18"
                    height="14"
                    rx="2"
                  />

                  <path d="M3 10h18" />
                  <path d="M7 15h2" />
                </svg>

              </span>

            </div>

          </div>

          <!-- CARD HOLDER -->
          <div class="form-group">

            <label>
              Card Holder Name
              <span class="required">*</span>
            </label>

            <input
              type="text"
              v-model="cardHolder"
              placeholder="Cameron Williamson"
              autocomplete="cc-name"
            />

          </div>

          <!-- EXPIRY / CVV / MASTERCARD -->
          <div class="form-row">

            <!-- EXPIRY -->
            <div class="form-group">

              <label>
                Expiry Date
                <span class="required">*</span>
              </label>

              <input
                type="text"
                v-model="expiry"
                maxlength="7"
                placeholder="MM / YY"
                autocomplete="cc-exp"
                inputmode="numeric"
                @input="formatExpiry"
                @focus="activeField = 'expiry'"
                @blur="activeField = ''"
              />

            </div>

            <!-- CVV -->
            <div class="form-group">

              <label>
                CVV/CVV2
                <span class="required">*</span>
              </label>

              <input
                type="password"
                v-model="cvv"
                maxlength="3"
                placeholder="XXX"
                autocomplete="cc-csc"
                inputmode="numeric"
                @input="formatCVV"
                @focus="handleCVVFocus"
                @blur="handleCVVBlur"
              />

            </div>

            <!-- MASTERCARD -->
            <div class="mastercard-box">
              <span class="mc-red"></span>
              <span class="mc-yellow"></span>
            </div>

          </div>

          <!-- TOTAL -->
          <div class="separator"></div>

          <div class="total-row">

            <span>
              Total Amount:
            </span>

            <strong class="total-price">
              {{ formattedPrice }}DH
            </strong>

          </div>

          <!-- PAY BUTTON -->
          <button
            type="button"
            class="payment-btn"
            :disabled="processing"
            @click="processPayment"
          >

            <span v-if="!processing">
              Pay {{ formattedPrice }}DH
            </span>

            <span
              v-else
              class="processing-content"
            >
              <span class="loader"></span>
              Traitement en cours...
            </span>

          </button>

        </section>

      </div>

    </main>

    <!-- FOOTER -->
    <footer>
      <p>
        © 2026 PAYLOOP. Tous droits réservés.
      </p>
    </footer>

    <!-- =====================================================
         QR MODAL
    ====================================================== -->
    <div
      v-if="showQR"
      class="qr-modal-overlay"
      @click.self="showQR = false"
    >

      <div class="qr-modal">

        <button
          type="button"
          class="qr-close"
          @click="showQR = false"
        >
          ×
        </button>

        <h3>
          Scan QR code
        </h3>

        <p>
          Scannez ce code pour voir les informations du paiement.
        </p>

        <div class="qr-large">

          <QrcodeVue
            :value="qrValue"
            :size="220"
            level="H"
          />

        </div>

        <div class="qr-info">

          <strong>
            {{ plan }}
          </strong>

          <span>
            {{ formattedPrice }}DH
          </span>

        </div>

      </div>

    </div>

    <!-- =====================================================
         ALTERNATIVE PAYMENT MODAL
    ====================================================== -->
    <div
      v-if="showPaymentModal"
      class="payment-modal-overlay"
      @click.self="showPaymentModal = false"
    >

      <div class="payment-modal">

        <!-- CLOSE -->
        <button
          type="button"
          class="payment-modal-close"
          @click="showPaymentModal = false"
        >
          ×
        </button>

        <!-- ICON -->
        <div class="payment-modal-icon">

          <span
            v-if="selectedPaymentMethod === 'Google Pay'"
            class="modal-google"
          >
            G
          </span>

          <span
            v-else-if="selectedPaymentMethod === 'Apple Pay'"
            class="modal-apple"
          >
            ●
          </span>

          <span
            v-else
            class="modal-paypal"
          >
            P
          </span>

        </div>

        <h3>
          {{ selectedPaymentMethod }}
        </h3>

        <p class="payment-modal-description">
          Vous avez choisi le paiement avec
          <strong>
            {{ selectedPaymentMethod }}
          </strong>.
        </p>

        <!-- PRICE -->
        <div class="payment-modal-price">

          <span>
            Montant à payer
          </span>

          <strong>
            {{ formattedPrice }}DH
          </strong>

        </div>

        <!-- INFO -->
        <div class="demo-notice">

          <span class="notice-icon">
            ℹ
          </span>

          <span>
            Paiement enregistré dans votre compte.
          </span>

        </div>

        <!-- CONFIRM -->
        <button
          type="button"
          class="confirm-payment-btn"
          :disabled="processing"
          @click="confirmAlternativePayment"
        >

          <span v-if="!processing">
            Confirmer le paiement
          </span>

          <span
            v-else
            class="processing-content"
          >
            <span class="loader"></span>
            Traitement...
          </span>

        </button>

        <!-- CANCEL -->
        <button
          v-if="!processing"
          type="button"
          class="cancel-payment-btn"
          @click="showPaymentModal = false"
        >
          Annuler
        </button>

      </div>

    </div>

  </div>
</template>

<script setup>

import {
  ref,
  computed
} from 'vue'

import {
  useRoute,
  useRouter
} from 'vue-router'

import QrcodeVue from 'qrcode.vue'

import api from '@/api/axios'


/* =====================================================
   ROUTER
===================================================== */

const route = useRoute()
const router = useRouter()


/* =====================================================
   PAYMENT DATA
===================================================== */

const plan = computed(() => {
  return route.query.plan || 'Starter'
})


const price = computed(() => {

  const value = Number(route.query.price)

  return Number.isFinite(value) && value > 0
    ? value
    : 99

})


/* =====================================================
   INVOICE ID
===================================================== */

const invoiceId = computed(() => {

  const value = Number(
    route.query.invoice_id
  )

  return Number.isInteger(value) && value > 0
    ? value
    : null

})


/* =====================================================
   PRICE FORMAT
===================================================== */

const formattedPrice = computed(() => {

  return Number(price.value).toFixed(2)

})


/* =====================================================
   QR CODE
===================================================== */

const showQR = ref(false)


const qrValue = computed(() => {

  return [
    'PAYLOOP',
    `Invoice: ${invoiceId.value ?? 'N/A'}`,
    `Plan: ${plan.value}`,
    `Amount: ${formattedPrice.value}DH`,
    'Currency: MAD'
  ].join('\n')

})


/* =====================================================
   FORM
===================================================== */

const processing = ref(false)

const cardNumber = ref('')
const cardHolder = ref('')
const expiry = ref('')
const cvv = ref('')


/* =====================================================
   ALTERNATIVE PAYMENT
===================================================== */

const selectedPaymentMethod = ref('')
const showPaymentModal = ref(false)


/* =====================================================
   CARD ANIMATION
===================================================== */

const showCVV = ref(false)
const activeField = ref('')


/* =====================================================
   CARD DISPLAY
===================================================== */

const displayCardNumber = computed(() => {

  if (!cardNumber.value) {
    return '4455 5491 6118 6164'
  }

  return cardNumber.value

})


const displayCardHolder = computed(() => {

  if (!cardHolder.value.trim()) {
    return 'CAMERON WILLIAMSON'
  }

  return cardHolder.value.toUpperCase()

})


const displayExpiry = computed(() => {

  if (!expiry.value) {
    return 'MM / YY'
  }

  return expiry.value

})


const displayCVV = computed(() => {

  if (!cvv.value) {
    return '•••'
  }

  return cvv.value

})


/* =====================================================
   FORMAT CARD NUMBER
===================================================== */

function formatCardNumber(event) {

  let value = event.target.value

  value = value.replace(/\D/g, '')

  value = value.substring(0, 16)

  value = value.replace(
    /(.{4})/g,
    '$1 '
  )

  cardNumber.value = value.trim()

}


/* =====================================================
   FORMAT EXPIRY
===================================================== */

function formatExpiry(event) {

  let value = event.target.value

  value = value.replace(/\D/g, '')

  value = value.substring(0, 4)

  if (value.length >= 3) {

    value =
      value.substring(0, 2)
      + ' / '
      + value.substring(2)

  }

  expiry.value = value

}


/* =====================================================
   FORMAT CVV
===================================================== */

function formatCVV(event) {

  let value = event.target.value

  value = value.replace(/\D/g, '')

  value = value.substring(0, 3)

  cvv.value = value

}


/* =====================================================
   CVV FOCUS
===================================================== */

function handleCVVFocus() {

  showCVV.value = true

  activeField.value = 'cvv'

}


/* =====================================================
   CVV BLUR
===================================================== */

function handleCVVBlur() {

  setTimeout(() => {
    showCVV.value = false
  }, 150)

  activeField.value = ''

}


/* =====================================================
   SELECT PAYMENT METHOD
===================================================== */

function selectPaymentMethod(method) {

  selectedPaymentMethod.value = method

  showPaymentModal.value = true

}


/* =====================================================
   CHECK INVOICE
===================================================== */

function validateInvoice() {

  if (!invoiceId.value) {

    alert(
      'ID de facture introuvable.'
    )

    console.error(
      'invoice_id absent de l URL :',
      route.query
    )

    return false
  }

  return true

}


/* =====================================================
   ERROR MESSAGE AXIOS
===================================================== */

function getApiErrorMessage(error) {

  if (error.response?.data) {

    const data = error.response.data

    if (data.message) {
      return data.message
    }

    if (data.error) {
      return data.error
    }

    if (data.errors) {

      const firstError =
        Object.values(data.errors)[0]

      if (Array.isArray(firstError)) {
        return firstError[0]
      }

      if (typeof firstError === 'string') {
        return firstError
      }

    }

  }

  return (
    error.message ||
    'Une erreur est survenue lors du paiement.'
  )

}


/* =====================================================
   PROCESS CARD PAYMENT
===================================================== */

async function processPayment() {

  /* Vérifier invoice */
  if (!validateInvoice()) {
    return
  }


  /* Vérifier numéro carte */

  const cleanCardNumber =
    cardNumber.value.replace(/\s/g, '')

  if (cleanCardNumber.length !== 16) {

    alert(
      'Veuillez saisir un numéro de carte valide.'
    )

    return
  }


  /* Vérifier nom titulaire */

  if (!cardHolder.value.trim()) {

    alert(
      'Veuillez saisir le nom du titulaire.'
    )

    return
  }


  /* Vérifier expiration */

  if (expiry.value.length !== 7) {

    alert(
      "Veuillez saisir une date d'expiration valide."
    )

    return
  }


  /* Vérifier CVV */

  if (cvv.value.length !== 3) {

    alert(
      'Veuillez saisir un CVV valide.'
    )

    return
  }


  processing.value = true


  try {

    /* =====================================================
       ENVOI BACKEND AVEC AXIOS
    ====================================================== */

    const response = await api.post(
      '/pay',
      {
        invoice_id: invoiceId.value,
        method: 'card'
      }
    )


    /* =====================================================
       AXIOS RESPONSE
    ====================================================== */

    const data = response.data


    /* =====================================================
       SUCCESS
    ====================================================== */

    console.log(
      'Paiement enregistré :',
      data
    )


    alert(
      `Paiement de ${formattedPrice.value}DH effectué avec succès.`
    )


    /* =====================================================
       RETOUR CHECKOUT
    ====================================================== */

    router.push('/login')


  } catch (error) {

    console.error(
      'Erreur paiement :',
      error
    )

    alert(
      getApiErrorMessage(error)
    )

  } finally {

    processing.value = false

  }

}


/* =====================================================
   CONFIRM ALTERNATIVE PAYMENT
===================================================== */

async function confirmAlternativePayment() {

  /* Vérifier invoice */

  if (!validateInvoice()) {
    return
  }


  /* Déterminer méthode */

  let method = ''


  if (
    selectedPaymentMethod.value === 'PayPal'
  ) {

    method = 'paypal'

  }
  else if (
    selectedPaymentMethod.value === 'Google Pay'
  ) {

    method = 'google_pay'

  }
  else if (
    selectedPaymentMethod.value === 'Apple Pay'
  ) {

    method = 'apple_pay'

  }


  if (!method) {

    alert(
      'Méthode de paiement invalide.'
    )

    return
  }


  /* Vérifier token */

  const token =
    localStorage.getItem('token')


  if (!token) {

    alert(
      'Votre session a expiré. Veuillez vous reconnecter.'
    )

    router.push('/login')

    return
  }


  processing.value = true


  try {

    /* =====================================================
       ENVOI BACKEND AVEC AXIOS
    ====================================================== */

    const response = await api.post(
      '/payments',
      {
        invoice_id: invoiceId.value,
        amount: Number(price.value),
        method: method,
        transaction_id: 'TXN-' + Date.now(),
        status: 'success'
      }
    )


    /* =====================================================
       RESPONSE
    ====================================================== */

    const data = response.data


    /* =====================================================
       SUCCESS
    ====================================================== */

    console.log(
      'Paiement enregistré :',
      data
    )


    showPaymentModal.value = false


    alert(
      `Paiement de DH${formattedPrice.value} effectué avec ${selectedPaymentMethod.value}.`
    )


    /* =====================================================
       RETOUR CHECKOUT
    ====================================================== */

    router.push({
      path: '/checkout',
      query: {
        plan: plan.value,
        price: price.value,
        invoice_id: invoiceId.value
      }
    })


  } catch (error) {

    console.error(
      'Erreur paiement :',
      error
    )

    alert(
      getApiErrorMessage(error)
    )

  } finally {

    processing.value = false

  }

}


/* =====================================================
   GO BACK
===================================================== */

function goBack() {

  router.push({
    path: '/checkout',
    query: {
      plan: plan.value,
      price: price.value,
      invoice_id: invoiceId.value
    }
  })

}


/* =====================================================
   GO HOME
===================================================== */

function goHome() {

  router.push('/')

}

</script>

<style scoped>

* {
  box-sizing: border-box;
}


/* =====================================================
   PAGE
===================================================== */

.payment-page {
  min-height: 100vh;
  background: #ffffff;
  color: #172033;
}


/* =====================================================
   NAVBAR
===================================================== */

.navbar {
  height: 72px;
  background: #ffffff;
  border-bottom: 1px solid #eeeeee;
}


.nav-container {
  max-width: 1250px;
  height: 100%;
  margin: auto;
  padding: 0 30px;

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

.payment-container {
  max-width: 1250px;

  margin: auto;

  padding: 45px 30px 60px;
}


.payment-layout {
  display: grid;

  grid-template-columns: 1fr 1fr;

  min-height: 650px;

  overflow: hidden;

  border-radius: 12px;

  box-shadow:
    0 20px 60px rgba(0, 0, 0, 0.10);
}


/* =====================================================
   LEFT
===================================================== */

.visual-section {
  position: relative;

  min-height: 650px;

  overflow: hidden;

  background:
    radial-gradient(
      circle at 20% 20%,
      rgba(125, 72, 255, 0.75),
      transparent 30%
    ),
    radial-gradient(
      circle at 80% 85%,
      rgba(139, 92, 246, 0.8),
      transparent 30%
    ),
    linear-gradient(
      135deg,
      #080d25,
      #0c2345 55%,
      #08142d
    );
}


.visual-content {
  position: relative;

  width: 100%;
  height: 100%;

  min-height: 650px;
}


/* =====================================================
   GLOW
===================================================== */

.glow {
  position: absolute;

  width: 280px;
  height: 280px;

  border-radius: 50%;

  filter: blur(80px);

  opacity: 0.5;
}


.glow-1 {
  left: -100px;
  top: -80px;

  background: #7c3aed;
}


.glow-2 {
  right: -100px;
  bottom: -100px;

  background: #8b5cf6;
}


/* =====================================================
   CARD SCENE
===================================================== */

.card-scene {
  width: 430px;
  height: 270px;

  position: absolute;

  left: 50%;
  top: 50%;

  transform:
    translate(-50%, -50%)
    rotate(-12deg);

  perspective: 1200px;

  transform-style: preserve-3d;
}


.card-scene:hover {
  transform:
    translate(-50%, -50%)
    rotate(-5deg)
    translateY(-10px);
}


/* =====================================================
   CARD
===================================================== */

.bank-card {
  position: absolute;

  width: 100%;
  height: 100%;

  border-radius: 20px;

  backface-visibility: hidden;

  transition:
    transform 0.7s cubic-bezier(
      .4,
      .2,
      .2,
      1
    );

  box-shadow:
    0 30px 60px rgba(0, 0, 0, 0.40);

  overflow: hidden;
}


/* =====================================================
   FRONT
===================================================== */

.card-front {
  padding: 28px;

  color: #ffffff;

  background:
    linear-gradient(
      135deg,
      #111b38,
      #273b63 45%,
      #7c3aed
    );

  transform: rotateY(0deg);

  z-index: 2;
}


.card-front::before {
  content: "";

  position: absolute;

  width: 320px;
  height: 320px;

  right: -100px;
  bottom: -170px;

  border-radius: 50%;

  background:
    radial-gradient(
      circle,
      rgba(255,255,255,0.35),
      transparent 65%
    );
}


/* =====================================================
   CARD TOP
===================================================== */

.card-top {
  display: flex;

  align-items: center;
  justify-content: space-between;

  position: relative;

  z-index: 2;
}


/* =====================================================
   CHIP
===================================================== */

.chip {
  width: 45px;
  height: 34px;

  border-radius: 7px;

  position: relative;

  background:
    linear-gradient(
      135deg,
      #f4d27a,
      #c69b3c
    );

  box-shadow:
    inset 0 0 0 1px rgba(0,0,0,0.2);
}


.chip::before {
  content: "";

  position: absolute;

  width: 100%;
  height: 1px;

  top: 50%;
  left: 0;

  background:
    rgba(80,50,10,0.5);
}


.chip::after {
  content: "";

  position: absolute;

  width: 1px;
  height: 100%;

  left: 50%;
  top: 0;

  background:
    rgba(80,50,10,0.5);
}


/* =====================================================
   VISA
===================================================== */

.visa {
  font-size: 27px;

  font-weight: 900;

  font-style: italic;

  letter-spacing: -2px;
}


/* =====================================================
   CARD NUMBER
===================================================== */

.card-number {
  position: relative;

  margin-top: 55px;

  font-size: 22px;

  letter-spacing: 3px;

  font-weight: 500;

  white-space: nowrap;

  text-shadow:
    0 2px 4px rgba(0,0,0,0.3);

  z-index: 2;
}


/* =====================================================
   CARD BOTTOM
===================================================== */

.card-bottom {
  position: absolute;

  left: 28px;
  right: 28px;
  bottom: 25px;

  display: flex;

  justify-content: space-between;
  align-items: flex-end;

  z-index: 2;
}


.card-bottom small {
  display: block;

  font-size: 8px;

  letter-spacing: 1px;

  opacity: 0.7;

  margin-bottom: 4px;
}


.card-name {
  font-size: 13px;

  text-transform: uppercase;

  letter-spacing: 1px;

  font-weight: 500;

  max-width: 250px;

  overflow: hidden;

  text-overflow: ellipsis;

  white-space: nowrap;
}


.expiry-display {
  display: flex;

  flex-direction: column;

  text-align: right;
}


.expiry-display span {
  font-size: 13px;

  letter-spacing: 1px;
}


/* =====================================================
   BACK
===================================================== */

.card-back-side {
  color: #ffffff;

  background:
    linear-gradient(
      135deg,
      #1e293b,
      #111827
    );

  transform: rotateY(180deg);
}


.card-scene.flipped .card-front {
  transform: rotateY(-180deg);
}


.card-scene.flipped .card-back-side {
  transform: rotateY(0deg);
}


/* =====================================================
   MAGNETIC STRIP
===================================================== */

.magnetic-strip {
  width: 100%;

  height: 58px;

  margin-top: 45px;

  background: #080808;
}


/* =====================================================
   CVV
===================================================== */

.cvv-area {
  margin: 30px;
}


.cvv-area > span {
  display: block;

  font-size: 10px;

  margin-bottom: 7px;

  opacity: 0.7;
}


.cvv-strip {
  height: 38px;

  background: #ffffff;

  color: #111827;

  border-radius: 5px;

  display: flex;

  align-items: center;

  justify-content: flex-end;

  padding: 0 12px;

  font-size: 14px;

  letter-spacing: 3px;

  font-weight: 700;
}


.back-text {
  margin: 0 30px;

  font-size: 9px;

  opacity: 0.5;
}


/* =====================================================
   PAYMENT SIDE
===================================================== */

.payment-card {
  background: #ffffff;

  padding: 65px 70px;

  display: flex;

  flex-direction: column;

  justify-content: center;
}


/* =====================================================
   HEADER
===================================================== */

.card-header {
  display: flex;

  align-items: flex-start;

  justify-content: space-between;

  margin-bottom: 25px;
}


.card-header h2 {
  margin: 0 0 5px;

  font-size: 27px;

  font-weight: 700;

  color: #172033;
}


.card-header p {
  margin: 0;

  color: #64748b;

  font-size: 13px;
}


/* =====================================================
   QR
===================================================== */

.qr-code-badge {
  border: none;

  background: transparent;

  display: flex;

  align-items: center;

  gap: 8px;

  color: #8b5cf6;

  font-size: 12px;

  font-weight: 600;

  cursor: pointer;

  padding: 5px 7px;

  border-radius: 7px;

  transition: 0.2s;
}


.qr-code-badge:hover {
  background: #f5f0ff;
}


.qr-code-badge :deep(canvas) {
  display: block;

  border-radius: 3px;
}


/* =====================================================
   METHODS
===================================================== */

.payment-methods-row {
  display: flex;

  gap: 10px;

  margin-bottom: 18px;
}


.method-btn {
  flex: 1;

  height: 42px;

  display: flex;

  align-items: center;

  justify-content: center;

  gap: 7px;

  border: none;

  border-radius: 8px;

  background: #faf8ff;

  color: #334155;

  font-size: 12px;

  font-weight: 600;

  cursor: pointer;

  transition:
    background 0.2s,
    transform 0.2s,
    box-shadow 0.2s;
}


.method-btn:hover {
  background: #f1eaff;

  transform: translateY(-1px);

  box-shadow:
    0 5px 15px
    rgba(124, 58, 237, 0.10);
}


.method-btn:active {
  transform: translateY(0);
}


.google-icon {
  color: #4285f4;

  font-size: 18px;

  font-weight: 800;
}


.apple-icon {
  color: #111827;

  font-size: 15px;
}


.paypal-icon {
  color: #2563eb;

  font-size: 18px;

  font-weight: 800;
}


/* =====================================================
   DIVIDER
===================================================== */

.divider {
  display: flex;

  align-items: center;

  color: #94a3b8;

  font-size: 12px;

  margin: 8px 0 20px;
}


.divider::before,
.divider::after {
  content: "";

  flex: 1;

  height: 1px;

  background: #e5e7eb;
}


.divider span {
  padding: 0 15px;
}


/* =====================================================
   FORM
===================================================== */

.form-group {
  display: flex;

  flex-direction: column;

  gap: 7px;

  margin-bottom: 18px;
}


.form-group label {
  font-size: 13px;

  font-weight: 600;

  color: #334155;
}


.required {
  color: #8b5cf6;
}


.form-group input,
.input-wrapper input {
  width: 100%;

  height: 43px;

  padding: 0 14px;

  border: 1px solid #d9d3e8;

  border-radius: 8px;

  background: #ffffff;

  color: #172033;

  font-size: 14px;

  outline: none;

  transition:
    border-color 0.2s,
    box-shadow 0.2s;
}


.form-group input:focus,
.input-wrapper input:focus {
  border-color: #8b5cf6;

  box-shadow:
    0 0 0 3px
    rgba(139, 92, 246, 0.10);
}


.form-group input::placeholder {
  color: #a1a1aa;
}


/* =====================================================
   INPUT ICON
===================================================== */

.input-wrapper {
  position: relative;
}


.input-wrapper input {
  padding-right: 45px;
}


.input-icon {
  position: absolute;

  right: 14px;

  top: 50%;

  transform: translateY(-50%);

  color: #64748b;

  display: flex;

  align-items: center;
}


/* =====================================================
   EXPIRY / CVV
===================================================== */

.form-row {
  display: grid;

  grid-template-columns:
    1fr
    1fr
    95px;

  gap: 12px;
}


.form-row .form-group {
  margin-bottom: 0;
}


/* =====================================================
   MASTERCARD
===================================================== */

.mastercard-box {
  height: 43px;

  border: 1px solid #d9d3e8;

  border-radius: 8px;

  display: flex;

  align-items: center;

  justify-content: center;

  position: relative;
}


.mc-red,
.mc-yellow {
  width: 19px;

  height: 19px;

  border-radius: 50%;

  position: absolute;
}


.mc-red {
  background: #ef2029;

  transform: translateX(-7px);
}


.mc-yellow {
  background: #f7b600;

  transform: translateX(7px);

  opacity: 0.9;
}


/* =====================================================
   TOTAL
===================================================== */

.separator {
  width: 100%;

  height: 1px;

  background: #e5e7eb;

  margin: 28px 0 18px;
}


.total-row {
  display: flex;

  align-items: center;

  justify-content: space-between;

  margin-bottom: 18px;
}


.total-row span {
  font-size: 14px;

  font-weight: 700;

  color: #334155;
}


.total-price {
  color: #8b5cf6;

  font-size: 20px;

  font-weight: 800;
}


/* =====================================================
   PAYMENT BUTTON
===================================================== */

.payment-btn {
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


.payment-btn:hover:not(:disabled) {
  transform: translateY(-1px);

  box-shadow:
    0 10px 25px
    rgba(124, 58, 237, 0.35);
}


.payment-btn:active:not(:disabled) {
  transform: translateY(0);
}


.payment-btn:disabled {
  opacity: 0.65;

  cursor: not-allowed;
}


/* =====================================================
   LOADER
===================================================== */

.processing-content {
  display: flex;

  align-items: center;

  justify-content: center;

  gap: 10px;
}


.loader {
  width: 15px;

  height: 15px;

  border: 2px solid
    rgba(255,255,255,0.4);

  border-top-color: #ffffff;

  border-radius: 50%;

  animation:
    spin 0.7s linear infinite;
}


@keyframes spin {

  to {
    transform: rotate(360deg);
  }

}


/* =====================================================
   FOOTER
===================================================== */

footer {
  border-top: 1px solid #eeeeee;

  background: #ffffff;

  padding: 20px;

  text-align: center;

  color: #94a3b8;

  font-size: 12px;
}


footer p {
  margin: 0;
}


/* =====================================================
   MODALS
===================================================== */

.qr-modal-overlay,
.payment-modal-overlay {
  position: fixed;

  inset: 0;

  z-index: 9999;

  display: flex;

  align-items: center;

  justify-content: center;

  background:
    rgba(15, 23, 42, 0.65);

  backdrop-filter: blur(5px);
}


/* =====================================================
   QR MODAL
===================================================== */

.qr-modal {
  width: 360px;

  max-width: calc(100% - 40px);

  background: #ffffff;

  border-radius: 18px;

  padding: 30px;

  text-align: center;

  position: relative;

  box-shadow:
    0 25px 70px
    rgba(0, 0, 0, 0.25);
}


.qr-modal h3 {
  margin: 0 0 8px;

  font-size: 22px;

  color: #172033;
}


.qr-modal p {
  margin: 0 0 25px;

  color: #64748b;

  font-size: 13px;

  line-height: 1.5;
}


.qr-large {
  width: 250px;

  height: 250px;

  margin: auto;

  display: flex;

  align-items: center;

  justify-content: center;

  background: #ffffff;

  padding: 15px;

  border-radius: 12px;

  border: 1px solid #eeeeee;
}


.qr-large :deep(canvas) {
  display: block;
}


.qr-info {
  margin-top: 20px;

  display: flex;

  justify-content: space-between;

  align-items: center;

  padding: 12px 15px;

  border-radius: 8px;

  background: #faf8ff;
}


.qr-info strong {
  color: #172033;
}


.qr-info span {
  color: #8b5cf6;

  font-weight: 800;
}


.qr-close {
  position: absolute;

  top: 12px;
  right: 15px;

  width: 32px;
  height: 32px;

  border: none;

  border-radius: 50%;

  background: #f1f5f9;

  color: #475569;

  font-size: 22px;

  line-height: 1;

  cursor: pointer;

  transition: 0.2s;
}


.qr-close:hover {
  background: #ede9fe;

  color: #7c3aed;
}


/* =====================================================
   PAYMENT MODAL
===================================================== */

.payment-modal {
  width: 400px;

  max-width: calc(100% - 40px);

  background: #ffffff;

  border-radius: 20px;

  padding: 35px;

  text-align: center;

  position: relative;

  box-shadow:
    0 25px 80px
    rgba(0, 0, 0, 0.30);
}


.payment-modal-close {
  position: absolute;

  top: 14px;
  right: 16px;

  width: 32px;
  height: 32px;

  border: none;

  border-radius: 50%;

  background: #f1f5f9;

  color: #475569;

  font-size: 21px;

  cursor: pointer;

  transition: 0.2s;
}


.payment-modal-close:hover {
  background: #ede9fe;

  color: #7c3aed;
}


.payment-modal-icon {
  width: 64px;
  height: 64px;

  margin: 5px auto 18px;

  border-radius: 18px;

  display: flex;

  align-items: center;

  justify-content: center;

  background: #f5f3ff;
}


.modal-google {
  color: #4285f4;

  font-size: 32px;

  font-weight: 900;
}


.modal-apple {
  color: #111827;

  font-size: 28px;
}


.modal-paypal {
  color: #2563eb;

  font-size: 32px;

  font-weight: 900;
}


.payment-modal h3 {
  margin: 0 0 10px;

  font-size: 24px;

  color: #172033;
}


.payment-modal-description {
  margin: 0 auto 20px;

  color: #64748b;

  font-size: 14px;

  line-height: 1.6;
}


.payment-modal-description strong {
  color: #172033;
}


.payment-modal-price {
  display: flex;

  align-items: center;

  justify-content: space-between;

  padding: 15px 17px;

  background: #faf8ff;

  border: 1px solid #eee8ff;

  border-radius: 10px;

  margin-bottom: 15px;
}


.payment-modal-price span {
  color: #64748b;

  font-size: 13px;
}


.payment-modal-price strong {
  color: #8b5cf6;

  font-size: 22px;
}


.demo-notice {
  display: flex;

  align-items: center;

  justify-content: center;

  gap: 8px;

  padding: 11px;

  margin-bottom: 20px;

  border-radius: 8px;

  background: #f8fafc;

  color: #64748b;

  font-size: 11px;
}


.notice-icon {
  width: 18px;
  height: 18px;

  display: flex;

  align-items: center;
  justify-content: center;

  border-radius: 50%;

  background: #e2e8f0;

  color: #475569;

  font-weight: 700;
}


.confirm-payment-btn {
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


.confirm-payment-btn:hover:not(:disabled) {
  transform: translateY(-1px);

  box-shadow:
    0 10px 25px
    rgba(124, 58, 237, 0.35);
}


.confirm-payment-btn:disabled {
  opacity: 0.65;

  cursor: not-allowed;
}


.cancel-payment-btn {
  width: 100%;

  height: 42px;

  margin-top: 10px;

  border: none;

  border-radius: 8px;

  background: #f1f5f9;

  color: #475569;

  font-size: 13px;

  font-weight: 600;

  cursor: pointer;

  transition: 0.2s;
}


.cancel-payment-btn:hover {
  background: #e2e8f0;
}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 950px) {

  .payment-layout {
    grid-template-columns: 1fr;
  }

  .visual-section {
    min-height: 500px;
  }

  .visual-content {
    min-height: 500px;
  }

  .payment-card {
    padding: 45px 35px;
  }

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

  .navbar {
    height: 65px;
  }

  .nav-container {
    padding: 0 18px;
  }

  .logo {
    font-size: 17px;
  }

  .logo-icon {
    width: 32px;
    height: 32px;
  }

  .payment-container {
    padding: 0;
  }

  .payment-layout {
    border-radius: 0;
  }

  .visual-section {
    min-height: 370px;
  }

  .visual-content {
    min-height: 370px;
  }

  .card-scene {
    width: 310px;
    height: 195px;
  }

  .card-front {
    padding: 20px;
  }

  .chip {
    width: 36px;
    height: 27px;
  }

  .visa {
    font-size: 21px;
  }

  .card-number {
    margin-top: 38px;
    font-size: 14px;
    letter-spacing: 2px;
  }

  .card-bottom {
    left: 20px;
    right: 20px;
    bottom: 18px;
  }

  .card-bottom small {
    font-size: 6px;
  }

  .card-name {
    font-size: 9px;
  }

  .expiry-display span {
    font-size: 9px;
  }

  .magnetic-strip {
    margin-top: 32px;
    height: 40px;
  }

  .cvv-area {
    margin: 20px;
  }

  .payment-card {
    padding: 30px 20px;
  }

  .card-header h2 {
    font-size: 23px;
  }

  .payment-methods-row {
    flex-direction: column;
  }

  .form-row {
    grid-template-columns: 1fr 1fr;
  }

  .mastercard-box {
    grid-column: span 2;
  }

  .qr-modal {
    padding: 25px;
  }

  .qr-large {
    width: 220px;
    height: 220px;
  }

  .payment-modal {
    padding: 30px 22px;
  }

}

</style>