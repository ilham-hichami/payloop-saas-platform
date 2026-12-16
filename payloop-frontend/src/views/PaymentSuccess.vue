<template>
  <div class="result-page">

    <!-- NAVBAR -->
    <nav class="navbar">
      <div class="nav-container">

        <div class="logo" @click="goHome">
          <span class="logo-icon">P</span>
          <span>PAYLOOP</span>
        </div>

      </div>
    </nav>

    <!-- CONTENT -->
    <main class="result-container">

      <div class="success-card">

        <div class="success-icon">
          ✓
        </div>

        <span class="status-label">
          Paiement confirmé
        </span>

        <h1>
          Votre paiement a été effectué !
        </h1>

        <p class="description">
          Merci pour votre confiance. Votre abonnement
          PAYLOOP a été confirmé avec succès.
        </p>

        <!-- SUMMARY -->
        <div class="summary">

          <div class="summary-row">
            <span>Abonnement</span>
            <strong>{{ plan }}</strong>
          </div>

          <div class="summary-row">
            <span>Montant payé</span>
            <strong>{{ price }} DH</strong>
          </div>

          <div class="summary-row">
            <span>Statut</span>
            <span class="paid">
              Payé
            </span>
          </div>

        </div>

        <!-- ACTIVATION -->
        <div class="activation-message">

          <div class="activation-icon">
            ✓
          </div>

          <div>
            <strong>
              Votre espace entreprise est prêt
            </strong>

            <p>
              Vous pouvez maintenant accéder à votre
              espace PAYLOOP et commencer à gérer
              vos clients, abonnements et factures.
            </p>
          </div>

        </div>

        <!-- ACTIONS -->
        <div class="actions">

          <button
            class="primary-btn"
            @click="goToDashboard"
          >
            Accéder à mon espace
          </button>

          <button
            class="secondary-btn"
            @click="goHome"
          >
            Retour à l'accueil
          </button>

        </div>

        <p class="security-note">
          🔒 Votre paiement a été traité de manière sécurisée.
        </p>

      </div>

    </main>

    <!-- FOOTER -->
    <footer>
      <p>© 2026 PAYLOOP. Tous droits réservés.</p>
    </footer>

  </div>
</template>

<script setup>
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const plan = route.query.plan || 'Starter'
const price = Number(route.query.price) || 99

function goHome() {
  router.push('/')
}

function goToDashboard() {
  router.push('/dashboard')
}
</script>

<style scoped>
* {
  box-sizing: border-box;
}

.result-page {
  min-height: 100vh;
  background: #f8fafc;
  color: #172033;

  display: flex;
  flex-direction: column;
}

/* NAVBAR */

.navbar {
  background: white;
  border-bottom: 1px solid #e5e7eb;
}

.nav-container {
  max-width: 1200px;
  width: 100%;
  margin: auto;

  height: 72px;
  padding: 0 24px;

  display: flex;
  align-items: center;
}

.logo {
  display: flex;
  align-items: center;
  gap: 10px;

  font-size: 20px;
  font-weight: 800;

  cursor: pointer;
}

.logo-icon {
  width: 36px;
  height: 36px;

  display: flex;
  align-items: center;
  justify-content: center;

  border-radius: 10px;

  background: #2563eb;
  color: white;

  font-weight: 800;
}

/* CONTENT */

.result-container {
  flex: 1;

  max-width: 650px;
  width: 100%;

  margin: auto;

  padding: 60px 24px;
}

.success-card {
  background: white;

  border: 1px solid #e5e7eb;

  border-radius: 20px;

  padding: 45px 40px;

  text-align: center;

  box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06);
}

/* ICON */

.success-icon {
  width: 72px;
  height: 72px;

  margin: 0 auto 18px;

  display: flex;
  align-items: center;
  justify-content: center;

  border-radius: 50%;

  background: #10b981;
  color: white;

  font-size: 36px;
  font-weight: 700;
}

.status-label {
  display: inline-block;

  padding: 6px 12px;

  border-radius: 20px;

  background: #ecfdf5;
  color: #047857;

  font-size: 12px;
  font-weight: 700;

  margin-bottom: 15px;
}

/* TEXT */

.success-card h1 {
  margin: 0 0 12px;

  font-size: 30px;
  line-height: 1.2;
}

.description {
  max-width: 480px;

  margin: 0 auto 28px;

  color: #64748b;

  font-size: 15px;
  line-height: 1.6;
}

/* SUMMARY */

.summary {
  text-align: left;

  padding: 18px;

  background: #f8fafc;

  border-radius: 12px;

  margin-bottom: 20px;
}

.summary-row {
  display: flex;
  align-items: center;
  justify-content: space-between;

  padding: 9px 0;

  font-size: 14px;

  color: #64748b;
}

.summary-row strong {
  color: #172033;
}

.paid {
  padding: 5px 9px;

  border-radius: 6px;

  background: #dcfce7;
  color: #15803d;

  font-size: 12px;
  font-weight: 700;
}

/* ACTIVATION */

.activation-message {
  display: flex;
  gap: 12px;

  text-align: left;

  padding: 16px;

  background: #eff6ff;

  border-radius: 12px;

  margin-bottom: 25px;
}

.activation-icon {
  width: 26px;
  height: 26px;

  flex-shrink: 0;

  display: flex;
  align-items: center;
  justify-content: center;

  border-radius: 50%;

  background: #2563eb;
  color: white;

  font-size: 13px;
  font-weight: 700;
}

.activation-message strong {
  display: block;

  color: #1e40af;

  font-size: 14px;

  margin-bottom: 5px;
}

.activation-message p {
  margin: 0;

  color: #475569;

  font-size: 13px;

  line-height: 1.5;
}

/* BUTTONS */

.actions {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.primary-btn,
.secondary-btn {
  width: 100%;

  padding: 14px;

  border-radius: 10px;

  font-size: 14px;
  font-weight: 700;

  cursor: pointer;
}

.primary-btn {
  border: none;

  background: #2563eb;
  color: white;
}

.primary-btn:hover {
  background: #1d4ed8;
}

.secondary-btn {
  border: 1px solid #dbe1ea;

  background: white;
  color: #475569;
}

.secondary-btn:hover {
  background: #f8fafc;
}

/* NOTE */

.security-note {
  margin: 20px 0 0;

  color: #94a3b8;

  font-size: 12px;
}

/* FOOTER */

footer {
  padding: 25px;

  background: white;

  border-top: 1px solid #e5e7eb;

  text-align: center;

  color: #94a3b8;

  font-size: 12px;
}

/* RESPONSIVE */

@media (max-width: 500px) {

  .result-container {
    padding: 35px 16px;
  }

  .success-card {
    padding: 32px 20px;
  }

  .success-card h1 {
    font-size: 25px;
  }

}
</style>