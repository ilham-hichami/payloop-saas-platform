<template>
  <div class="payment-page">

    <!-- NAVBAR -->
    <nav class="navbar">
      <div class="nav-container">
        <div class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </div>

        <button
          v-if="step === 'card'"
          class="back-btn"
          @click="step = 'method'"
        >
          ← Retour
        </button>
      </div>
    </nav>

    <!-- MAIN -->
    <main class="payment-container">

      <!-- CHARGEMENT -->
      <div v-if="loading" class="loading">Chargement…</div>

      <!-- INTROUVABLE -->
      <div v-else-if="!invoice" class="error-card">
        <h2>❌ Facture introuvable</h2>
        <p>Le lien est peut-être expiré ou invalide.</p>
      </div>

      <!-- DÉJÀ PAYÉE -->
      <div v-else-if="invoice.status === 'paid'" class="error-card success-card">
        <div class="success-icon-big">✅</div>
        <h2>Facture déjà payée</h2>
        <p>Merci pour votre paiement</p>
      </div>

      <!-- PAIEMENT -->
      <div v-else class="payment-layout">

        <!-- ═══════════════════════════════════════════════
             LEFT : 3D CARD
        ═══════════════════════════════════════════════ -->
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
                    <span></span><span></span><span></span>
                  </div>
                  <div class="visa">VISA</div>
                </div>

                <div class="card-number">
                  {{ displayCardNumber }}
                </div>

                <div class="card-bottom">
                  <div class="holder-info">
                    <small>CARD HOLDER</small>
                    <div class="card-name">{{ displayCardHolder }}</div>
                  </div>
                  <div class="expiry-display">
                    <small>VALID THRU</small>
                    <span>{{ displayExpiry }}</span>
                  </div>
                </div>

              </div>

              <!-- BACK -->
              <div class="bank-card card-back-side">
                <div class="magnetic-strip"></div>
                <div class="cvv-area">
                  <span>CVV</span>
                  <div class="cvv-strip">{{ displayCVV }}</div>
                </div>
                <div class="back-text">This card is property of PAYLOOP.</div>
              </div>

            </div>

            <!-- MONTANT (sur le visuel) -->
            <div class="amount-overlay">
              <span>Montant à payer</span>
              <strong>{{ formatMoney(invoice.total) }}</strong>
            </div>

          </div>
        </section>

        <!-- ═══════════════════════════════════════════════
             RIGHT : FORM
        ═══════════════════════════════════════════════ -->
        <section class="payment-card">

          <!-- HEADER -->
          <div class="card-header">
            <div>
              <h2>Détails du paiement</h2>
              <p>
                Facture <strong>{{ invoice.invoice_number }}</strong>
              </p>
            </div>

            <!-- QR -->
            <button
              type="button"
              class="qr-code-badge"
              @click="showQR = true"
            >
              <span>QR code</span>
              <QrcodeVue :value="qrValue" :size="30" level="M" />
            </button>
          </div>

          <!-- CLIENT -->
          <div class="client-mini">
            <div class="client-avatar">
              {{ invoice.client?.first_name?.charAt(0) }}
            </div>
            <div>
              <strong>
                {{ invoice.client?.first_name }} {{ invoice.client?.last_name }}
              </strong>
              <span>{{ invoice.client?.email }}</span>
            </div>
          </div>

          <!-- ═══════════════════════════════════════════
               ÉTAPE 1 : CHOIX MÉTHODE
          ═══════════════════════════════════════════ -->
          <div v-if="step === 'method'" class="methods-step">

            <h3 class="methods-title">Choisir un moyen de paiement</h3>

            <div class="payment-methods-row">
              <button
                type="button"
                class="method-btn"
                @click="step = 'card'"
              >
                <span class="card-icon">💳</span>
                Carte bancaire
              </button>

              <button
                type="button"
                class="method-btn"
                @click="paySimple('paypal')"
              >
                <span class="paypal-icon">P</span>
                PayPal
              </button>

              <button
                type="button"
                class="method-btn"
                @click="paySimple('cash')"
              >
                <span class="cash-icon">💵</span>
                Espèces
              </button>
            </div>

          </div>

          <!-- ═══════════════════════════════════════════
               ÉTAPE 2 : FORM CARTE
          ═══════════════════════════════════════════ -->
          <form v-else @submit.prevent="payByCard" class="card-form">

            <!-- CARD NUMBER -->
            <div class="form-group">
              <label>
                Numéro de carte
                <span class="required">*</span>
              </label>
              <div class="input-wrapper">
                <input
                  type="text"
                  v-model="card.number"
                  maxlength="19"
                  placeholder="5678 1234 5678 1267"
                  inputmode="numeric"
                  autocomplete="cc-number"
                  @input="formatCardNumber"
                />
                <span class="input-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="M3 10h18" />
                    <path d="M7 15h2" />
                  </svg>
                </span>
              </div>
            </div>

            <!-- HOLDER -->
            <div class="form-group">
              <label>
                Titulaire de la carte
                <span class="required">*</span>
              </label>
              <input
                type="text"
                v-model="card.name"
                placeholder="Ex : Oumayma El khayati"
                autocomplete="cc-name"
              />
            </div>

            <!-- EXPIRY + CVV -->
            <div class="form-row">

              <div class="form-group">
                <label>
                  Expiration
                  <span class="required">*</span>
                </label>
                <input
                  type="text"
                  v-model="card.expiry"
                  maxlength="5"
                  placeholder="MM/YY"
                  inputmode="numeric"
                  autocomplete="cc-exp"
                  @input="formatExpiry"
                />
              </div>

              <div class="form-group">
                <label>
                  CVV
                  <span class="required">*</span>
                </label>
                <input
                  type="text"
                  v-model="card.cvv"
                  maxlength="4"
                  placeholder="XXX"
                  inputmode="numeric"
                  autocomplete="cc-csc"
                  @input="formatCVV"
                  @focus="showCVV = true"
                  @blur="handleCVVBlur"
                />
              </div>

              <div class="mastercard-box">
                <span class="mc-red"></span>
                <span class="mc-yellow"></span>
              </div>

            </div>

            <!-- ERROR -->
            <p v-if="errorMsg" class="error-msg">{{ errorMsg }}</p>

            <!-- TOTAL -->
            <div class="separator"></div>

            <div class="total-row">
              <span>Total à payer :</span>
              <strong class="total-price">
                {{ formatMoney(invoice.total) }}
              </strong>
            </div>

            <!-- PAY BUTTON -->
            <button
              type="submit"
              class="payment-btn"
              :disabled="processing"
            >
              <span v-if="!processing">
                Payer {{ formatMoney(invoice.total) }}
              </span>
              <span v-else class="processing-content">
                <span class="loader"></span>
                Traitement en cours…
              </span>
            </button>

          </form>

        </section>

      </div>

    </main>

    <!-- FOOTER -->
    <footer>
      <p>© 2026 PAYLOOP. Tous droits réservés.</p>
    </footer>

    <!-- QR MODAL -->
    <div
      v-if="showQR"
      class="qr-modal-overlay"
      @click.self="showQR = false"
    >
      <div class="qr-modal">
        <button class="qr-close" @click="showQR = false">×</button>
        <h3>Scan QR code</h3>
        <p>Scannez ce code pour voir les informations du paiement.</p>

        <div class="qr-large">
          <QrcodeVue :value="qrValue" :size="220" level="H" />
        </div>

        <div class="qr-info">
          <strong>{{ invoice.invoice_number }}</strong>
          <span>{{ formatMoney(invoice.total) }}</span>
        </div>
      </div>
    </div>

  </div>
</template>


<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import QrcodeVue from 'qrcode.vue'
import api from '@/api/axios'

const route = useRoute()

/* =====================================================
   STATE
===================================================== */
const invoice    = ref(null)
const loading    = ref(false)
const processing = ref(false)
const errorMsg   = ref('')

// 'method' | 'card'
const step = ref('method')

// Form dial carte
const card = ref({
  name:   '',
  number: '',
  expiry: '',
  cvv:    '',
})

// Animation
const showCVV = ref(false)


/* =====================================================
   QR VALUE
===================================================== */
const qrValue = computed(() => {
  if (!invoice.value) return ''

  return [
    'PAYLOOP',
    `Facture: ${invoice.value.invoice_number}`,
    `Montant: ${invoice.value.total} DH`,
    `Client: ${invoice.value.client?.first_name} ${invoice.value.client?.last_name}`,
  ].join('\n')
})


/* =====================================================
   CARD DISPLAY (3D preview)
===================================================== */
const displayCardNumber = computed(() => {
  if (!card.value.number) return '•••• •••• •••• ••••'
  return card.value.number
})

const displayCardHolder = computed(() => {
  if (!card.value.name.trim()) return 'VOTRE NOM'
  return card.value.name.toUpperCase()
})

const displayExpiry = computed(() => {
  if (!card.value.expiry) return 'MM/YY'
  return card.value.expiry
})

const displayCVV = computed(() => {
  if (!card.value.cvv) return '•••'
  return card.value.cvv
})


/* =====================================================
   CHARGER FACTURE
===================================================== */
async function fetchInvoice() {
  loading.value = true
  try {
    const { data } = await api.get(`/public/invoices/${route.params.token}`)
    invoice.value = data
    console.log('📥 Invoice:', data)
  } catch (e) {
    console.error('❌ Erreur:', e.response?.data)
    invoice.value = null
  } finally {
    loading.value = false
  }
}


/* =====================================================
   FORMATTER
===================================================== */
function formatCardNumber(e) {
  let v = e.target.value.replace(/\D/g, '').substring(0, 16)
  v = v.replace(/(.{4})/g, '$1 ').trim()
  card.value.number = v
}

function formatExpiry(e) {
  let v = e.target.value.replace(/\D/g, '').substring(0, 4)
  if (v.length >= 3) v = v.substring(0, 2) + '/' + v.substring(2)
  card.value.expiry = v
}

function formatCVV(e) {
  card.value.cvv = e.target.value.replace(/\D/g, '').substring(0, 4)
}

function handleCVVBlur() {
  setTimeout(() => { showCVV.value = false }, 150)
}


/* =====================================================
   PAYER PAR CARTE
===================================================== */
async function payByCard() {
  errorMsg.value = ''

  const cleanNumber = card.value.number.replace(/\s/g, '')

  if (cleanNumber.length < 13) {
    errorMsg.value = 'Numéro de carte invalide.'
    return
  }
  if (!card.value.name.trim()) {
    errorMsg.value = 'Nom du titulaire obligatoire.'
    return
  }
  if (card.value.expiry.length < 4) {
    errorMsg.value = "Date d'expiration invalide."
    return
  }
  if (card.value.cvv.length < 3) {
    errorMsg.value = 'CVV invalide.'
    return
  }

  processing.value = true

  try {
    await api.post(`/public/invoices/${route.params.token}/pay`, {
      method: 'card',
      card: {
        name:   card.value.name,
        number: cleanNumber,
        expiry: card.value.expiry,
        cvv:    card.value.cvv,
      },
    })

    alert('✅ Paiement effectué avec succès !')
    await fetchInvoice()
    step.value = 'method'

  } catch (e) {
    console.error('❌ Erreur paiement:', e)
    errorMsg.value = e.response?.data?.message || 'Erreur paiement'
  } finally {
    processing.value = false
  }
}


/* =====================================================
   PAYER SIMPLE (PayPal / Cash)
===================================================== */
async function paySimple(method) {
  if (!confirm(`Confirmer le paiement par ${method} ?`)) return

  processing.value = true
  try {
    await api.post(`/public/invoices/${route.params.token}/pay`, { method })
    alert('✅ Paiement effectué !')
    await fetchInvoice()
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur paiement')
  } finally {
    processing.value = false
  }
}


/* =====================================================
   HELPERS
===================================================== */
function formatMoney(a) {
  return new Intl.NumberFormat('fr-MA').format(Number(a || 0)) + ' DH'
}

function formatDate(d) {
  if (!d) return '—'
  return new Date(d).toLocaleDateString('fr-FR')
}

onMounted(fetchInvoice)
</script>


<style scoped>
* { box-sizing: border-box; }

/* =====================================================
   PAGE
===================================================== */
.payment-page {
  min-height: 100vh;
  background: #ffffff;
  color: #172033;
  font-family: 'Inter', Arial, sans-serif;
  display: flex;
  flex-direction: column;
}

/* =====================================================
   NAVBAR
===================================================== */
.navbar {
  height: 72px;
  background: #ffffff;
  border-bottom: 1px solid #eeeeee;
  flex-shrink: 0;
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
  font-size: 20px;
  font-weight: 800;
}

.logo-icon {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: #ffffff;
  font-weight: 800;
}

.logo-text { letter-spacing: 0.5px; }

.back-btn {
  border: none;
  background: transparent;
  color: #475569;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  font-family: inherit;
}

.back-btn:hover { color: #7c3aed; }

/* =====================================================
   MAIN
===================================================== */
.payment-container {
  max-width: 1250px;
  margin: auto;
  padding: 45px 30px 60px;
  width: 100%;
  flex: 1;
}

.loading {
  text-align: center;
  padding: 80px;
  color: #6b7280;
}

.error-card {
  max-width: 500px;
  margin: 60px auto;
  background: white;
  border-radius: 16px;
  padding: 50px 40px;
  text-align: center;
  border: 1px solid #e5e7eb;
  box-shadow: 0 10px 40px rgba(23, 32, 51, 0.06);
}

.error-card h2 {
  margin: 0 0 10px;
  font-size: 22px;
  color: #172033;
}

.error-card p { color: #6b7280; margin: 0; }

.success-card { border-color: #86efac; }
.success-icon-big { font-size: 60px; margin-bottom: 15px; }

/* =====================================================
   LAYOUT
===================================================== */
.payment-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
  min-height: 650px;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.10);
}

/* =====================================================
   LEFT — VISUAL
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
    linear-gradient(135deg, #080d25, #0c2345 55%, #08142d);
}

.visual-content {
  position: relative;
  width: 100%;
  height: 100%;
  min-height: 650px;
}

/* GLOW */
.glow {
  position: absolute;
  width: 280px;
  height: 280px;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.5;
}

.glow-1 { left: -100px; top: -80px; background: #7c3aed; }
.glow-2 { right: -100px; bottom: -100px; background: #8b5cf6; }

/* =====================================================
   3D CARD SCENE
===================================================== */
.card-scene {
  width: 430px;
  height: 270px;
  position: absolute;
  left: 50%;
  top: 45%;
  transform: translate(-50%, -50%) rotate(-12deg);
  perspective: 1200px;
  transform-style: preserve-3d;
  transition: transform 0.5s ease;
}

.card-scene.flipped {
  transform: translate(-50%, -50%) rotate(-12deg) rotateY(180deg);
}

.bank-card {
  position: absolute;
  width: 100%;
  height: 100%;
  border-radius: 20px;
  backface-visibility: hidden;
  transition: transform 0.7s cubic-bezier(.4, .2, .2, 1);
  box-shadow: 0 30px 60px rgba(0, 0, 0, 0.40);
  overflow: hidden;
}

/* FRONT */
.card-front {
  padding: 28px;
  color: #ffffff;
  background: linear-gradient(135deg, #111b38, #273b63 45%, #7c3aed);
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
  background: radial-gradient(circle, rgba(255,255,255,0.35), transparent 65%);
}

.card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  z-index: 2;
}

.chip {
  width: 45px;
  height: 34px;
  border-radius: 7px;
  position: relative;
  background: linear-gradient(135deg, #f4d27a, #c69b3c);
  box-shadow: inset 0 0 0 1px rgba(0,0,0,0.2);
}

.chip::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 1px;
  top: 50%;
  left: 0;
  background: rgba(80,50,10,0.5);
}

.chip::after {
  content: "";
  position: absolute;
  width: 1px;
  height: 100%;
  left: 50%;
  top: 0;
  background: rgba(80,50,10,0.5);
}

.visa {
  font-size: 27px;
  font-weight: 900;
  font-style: italic;
  letter-spacing: -2px;
}

.card-number {
  position: relative;
  margin-top: 55px;
  font-size: 22px;
  letter-spacing: 3px;
  font-weight: 500;
  white-space: nowrap;
  text-shadow: 0 2px 4px rgba(0,0,0,0.3);
  z-index: 2;
}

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

.expiry-display span { font-size: 13px; letter-spacing: 1px; }

/* BACK */
.card-back-side {
  color: #ffffff;
  background: linear-gradient(135deg, #1e293b, #111827);
  transform: rotateY(180deg);
}

.magnetic-strip {
  width: 100%;
  height: 58px;
  margin-top: 45px;
  background: #080808;
}

.cvv-area { margin: 30px; }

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

/* AMOUNT OVERLAY */
.amount-overlay {
  position: absolute;
  bottom: 30px;
  left: 30px;
  right: 30px;
  background: rgba(255, 255, 255, 0.10);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 12px;
  padding: 15px 20px;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.amount-overlay span { font-size: 12px; opacity: 0.85; }
.amount-overlay strong { font-size: 22px; }

/* =====================================================
   RIGHT — PAYMENT CARD
===================================================== */
.payment-card {
  background: #ffffff;
  padding: 50px 55px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  overflow-y: auto;
}

.card-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  margin-bottom: 20px;
}

.card-header h2 {
  margin: 0 0 5px;
  font-size: 24px;
  font-weight: 700;
  color: #172033;
}

.card-header p {
  margin: 0;
  color: #64748b;
  font-size: 13px;
}

.card-header p strong {
  color: #7c3aed;
  font-weight: 600;
}

/* QR */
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
  font-family: inherit;
}

.qr-code-badge:hover { background: #f5f0ff; }

.qr-code-badge :deep(canvas) {
  display: block;
  border-radius: 3px;
}

/* CLIENT */
.client-mini {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 15px;
  background: #faf9ff;
  border: 1px solid #eeeafd;
  border-radius: 10px;
  margin-bottom: 22px;
}

.client-avatar {
  width: 38px;
  height: 38px;
  min-width: 38px;
  border-radius: 50%;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
}

.client-mini > div:last-child {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.client-mini strong {
  font-size: 13px;
  color: #172033;
}

.client-mini span {
  font-size: 11px;
  color: #9ca3af;
  margin-top: 2px;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* =====================================================
   METHODS
===================================================== */
.methods-step { padding: 10px 0; }

.methods-title {
  font-size: 14px;
  font-weight: 600;
  color: #334155;
  margin: 0 0 15px;
}

.payment-methods-row {
  display: flex;
  gap: 10px;
}

.method-btn {
  flex: 1;
  height: 90px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  background: white;
  color: #334155;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: .2s;
  font-family: inherit;
}

.method-btn:hover {
  border-color: #7c3aed;
  background: #faf9ff;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(124, 58, 237, 0.10);
}

.card-icon,
.cash-icon {
  font-size: 24px;
}

.paypal-icon {
  color: #2563eb;
  font-size: 24px;
  font-weight: 900;
}

/* =====================================================
   FORM
===================================================== */
.card-form { padding: 5px 0; }

.form-group {
  display: flex;
  flex-direction: column;
  gap: 7px;
  margin-bottom: 16px;
}

.form-group label {
  font-size: 13px;
  font-weight: 600;
  color: #334155;
}

.required { color: #8b5cf6; }

.form-group input,
.input-wrapper input {
  width: 100%;
  height: 45px;
  padding: 0 14px;
  border: 1px solid #d9d3e8;
  border-radius: 9px;
  background: #ffffff;
  color: #172033;
  font-size: 14px;
  outline: none;
  font-family: inherit;
  transition: .2s;
}

.form-group input::placeholder { color: #a1a1aa; }

.form-group input:focus,
.input-wrapper input:focus {
  border-color: #8b5cf6;
  box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.10);
}

.input-wrapper { position: relative; }
.input-wrapper input { padding-right: 45px; }

.input-icon {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #64748b;
  display: flex;
  align-items: center;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr 70px;
  gap: 12px;
}

.form-row .form-group { margin-bottom: 0; }

.mastercard-box {
  height: 45px;
  border: 1px solid #d9d3e8;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  margin-top: 27px;
}

.mc-red,
.mc-yellow {
  width: 18px;
  height: 18px;
  border-radius: 50%;
  position: absolute;
}

.mc-red { background: #ef2029; transform: translateX(-6px); }
.mc-yellow { background: #f7b600; transform: translateX(6px); opacity: 0.9; }

/* ERROR */
.error-msg {
  color: #dc2626;
  background: #fef2f2;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  margin: 5px 0 15px;
  border: 1px solid #fecaca;
}

/* TOTAL */
.separator {
  width: 100%;
  height: 1px;
  background: #e5e7eb;
  margin: 22px 0 18px;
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
  font-size: 22px;
  font-weight: 800;
}

/* PAY BUTTON */
.payment-btn {
  width: 100%;
  height: 48px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  color: #ffffff;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
  transition: .2s;
  font-family: inherit;
}

.payment-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(124, 58, 237, 0.35);
}

.payment-btn:disabled { opacity: 0.65; cursor: not-allowed; }

/* LOADER */
.processing-content {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.loader {
  width: 15px;
  height: 15px;
  border: 2px solid rgba(255,255,255,0.4);
  border-top-color: #ffffff;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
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
  flex-shrink: 0;
}

footer p { margin: 0; }

/* =====================================================
   MODALS
===================================================== */
.qr-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15, 23, 42, 0.65);
  backdrop-filter: blur(5px);
}

.qr-modal {
  width: 360px;
  max-width: calc(100% - 40px);
  background: #ffffff;
  border-radius: 18px;
  padding: 30px;
  text-align: center;
  position: relative;
  box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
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

.qr-info {
  margin-top: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 15px;
  border-radius: 8px;
  background: #faf8ff;
}

.qr-info strong { color: #172033; }
.qr-info span { color: #8b5cf6; font-weight: 800; }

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
  font-family: inherit;
}

.qr-close:hover {
  background: #ede9fe;
  color: #7c3aed;
}

/* =====================================================
   RESPONSIVE
===================================================== */
@media (max-width: 950px) {
  .payment-layout {
    grid-template-columns: 1fr;
  }

  .visual-section { min-height: 500px; }

  .visual-content { min-height: 500px; }

  .payment-card { padding: 40px 30px; }

  .card-scene {
    width: 380px;
    height: 240px;
  }
}

@media (max-width: 600px) {
  .navbar { height: 65px; }

  .nav-container { padding: 0 18px; }

  .logo { font-size: 17px; }

  .logo-icon { width: 32px; height: 32px; }

  .payment-container { padding: 0; }

  .payment-layout { border-radius: 0; }

  .visual-section { min-height: 370px; }

  .visual-content { min-height: 370px; }

  .card-scene { width: 310px; height: 195px; }

  .card-front { padding: 20px; }

  .card-number { margin-top: 38px; font-size: 14px; letter-spacing: 2px; }

  .card-bottom { left: 20px; right: 20px; bottom: 18px; }

  .card-name { font-size: 9px; }

  .expiry-display span { font-size: 9px; }

  .amount-overlay {
    bottom: 15px;
    left: 15px;
    right: 15px;
    padding: 10px 15px;
  }

  .amount-overlay strong { font-size: 18px; }

  .payment-card { padding: 30px 20px; }

  .payment-methods-row { flex-direction: column; }

  .form-row { grid-template-columns: 1fr 1fr; }

  .mastercard-box { display: none; }
}
</style>