<template>
  <div class="pricing-page">

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">
      <div class="container nav-content">

        <router-link to="/" class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </router-link>

        <div class="nav-right">
          <span>Déjà client ?</span>

          <button class="btn-login" @click="goToLogin">
            Se connecter
          </button>
        </div>

      </div>
    </header>


    <!-- ================= HERO ================= -->
    <section class="pricing-hero">
      <div class="container">

        <div class="hero-icon">
          <svg
            width="30"
            height="30"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="M3 10h18" />
            <path d="M7 15h3" />
          </svg>
        </div>

        <span class="badge">
          Abonnements PAYLOOP
        </span>

        <h1>
          Choisissez l'offre adaptée<br />
          à votre entreprise.
        </h1>

        <p>
          Commencez à gérer vos clients, abonnements,
          paiements et factures simplement.
        </p>

      </div>
    </section>


    <!-- ================= PRICING CARDS ================= -->
    <section class="pricing-section">
      <div class="pricing-grid">

        <!-- ============= STARTER ============= -->
        <div class="pricing-card">

          <div class="card-top">
            <div class="plan-icon">
              <svg
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M4 19V9" />
                <path d="M10 19V5" />
                <path d="M16 19v-8" />
                <path d="M22 19H2" />
              </svg>
            </div>

            <h2>Starter</h2>

            <p>
              Pour les petites entreprises
              qui débutent.
            </p>
          </div>

          <div class="price">
            <strong>199 DH</strong>
            <span>/ mois</span>
          </div>

          <button
            class="choose-btn"
            @click="choosePlan('Starter', 199, 2)"
          >
            Choisir cette offre
          </button>

          <div class="separator"></div>

          <ul>
            <li>
              <span class="check">✓</span>
              Gestion des clients
            </li>

            <li>
              <span class="check">✓</span>
              Gestion des abonnements
            </li>

            <li>
              <span class="check">✓</span>
              Suivi des paiements
            </li>

            <li>
              <span class="check">✓</span>
              Factures
            </li>

            <li>
              <span class="check">✓</span>
              Tableau de bord
            </li>
          </ul>

        </div>


        <!-- ============= BUSINESS ============= -->
        <div class="pricing-card popular">

          <div class="popular-label">
            Plus populaire
          </div>

          <div class="card-top">

            <div class="plan-icon">
              <svg
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="3" y="7" width="18" height="13" rx="2" />
                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                <path d="M3 12h18" />
              </svg>
            </div>

            <h2>Business</h2>

            <p>
              Pour les entreprises avec
              des besoins avancés.
            </p>

          </div>

          <div class="price">
            <strong>399 DH</strong>
            <span>/ mois</span>
          </div>

          <button
            class="choose-btn"
            @click="choosePlan('Business', 399, 3)"
          >
            Choisir cette offre
          </button>

          <div class="separator"></div>

          <ul>
            <li>
              <span class="check">✓</span>
              Toutes les fonctionnalités Starter
            </li>

            <li>
              <span class="check">✓</span>
              Multi-utilisateurs
            </li>

            <li>
              <span class="check">✓</span>
              Gestion avancée
            </li>

            <li>
              <span class="check">✓</span>
              Statistiques détaillées
            </li>

            <li>
              <span class="check">✓</span>
              Support dédié
            </li>
          </ul>

        </div>

      </div>
    </section>


    <!-- ================= INFORMATION ================= -->
    <section class="information">
      <div class="container information-grid">

        <div class="info-box">
          <div class="info-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
              <path d="M9 12l2 2 4-4" />
            </svg>
          </div>
          <div>
            <h3>Paiement sécurisé</h3>
            <p>Votre abonnement sera activé après confirmation du paiement.</p>
          </div>
        </div>

        <div class="info-box">
          <div class="info-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 12a9 9 0 0 1 15.5-6.2" />
              <path d="M21 12a9 9 0 0 1-15.5 6.2" />
              <path d="M18 3v4h-4" />
              <path d="M6 21v-4h4" />
            </svg>
          </div>
          <div>
            <h3>Gestion simple</h3>
            <p>Gérez votre abonnement depuis votre espace entreprise.</p>
          </div>
        </div>

        <div class="info-box">
          <div class="info-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9" />
              <path d="m9 12 2 2 4-4" />
            </svg>
          </div>
          <div>
            <h3>Activation après paiement</h3>
            <p>L'accès aux fonctionnalités PAYLOOP est disponible après activation.</p>
          </div>
        </div>

      </div>
    </section>


    <!-- ================= FOOTER ================= -->
    <footer>
      <div class="container footer-content">

        <router-link to="/" class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </router-link>

        <p>Gestion simple des abonnements et paiements.</p>

      </div>
    </footer>

  </div>
</template>


<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

function choosePlan(plan, price, planId) {
  router.push({
    path: '/checkout',
    query: {
      plan: plan,
      price: price,
      plan_id: planId,
    }
  })
}

function goToLogin() {
  router.push('/login')
}
</script>


<style scoped>

* { box-sizing: border-box; }

.pricing-page {
  min-height: 100vh;
  background: #ffffff;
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
  border-bottom: 1px solid #eeeeee;
  background: rgba(255, 255, 255, 0.96);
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

.nav-right {
  display: flex;
  align-items: center;
  gap: 15px;
  color: #6b7280;
  font-size: 14px;
}

.btn-login {
  background: white;
  color: #7c3aed;
  border: 1px solid #ddd6fe;
  padding: 9px 17px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.2s;
}

.btn-login:hover {
  background: #f5f0ff;
  border-color: #c4b5fd;
}


/* ================= HERO ================= */

.pricing-hero {
  position: relative;
  text-align: center;
  padding: 72px 0 48px;
  background:
    radial-gradient(circle at 20% 10%, rgba(124, 58, 237, 0.07), transparent 28%),
    radial-gradient(circle at 80% 30%, rgba(139, 92, 246, 0.06), transparent 28%),
    #ffffff;
}

.hero-icon {
  width: 62px;
  height: 62px;
  margin: 0 auto 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #7c3aed;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(124, 58, 237, 0.10);
}

.badge {
  display: inline-block;
  background: #f5f0ff;
  color: #7c3aed;
  border: 1px solid #e9ddff;
  padding: 7px 14px;
  border-radius: 30px;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 18px;
}

.pricing-hero h1 {
  margin: 0;
  color: #172033;
  font-size: 46px;
  line-height: 1.12;
  letter-spacing: -1.5px;
}

.pricing-hero p {
  max-width: 600px;
  margin: 20px auto 0;
  color: #6b7280;
  line-height: 1.7;
  font-size: 17px;
}


/* ================= PRICING ================= */

.pricing-section {
  padding: 55px 0 80px;
  flex: 1;
}

/* ✅ 2 cards f west dial la page */
.pricing-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 30px;
  max-width: 850px;
  margin: 0 auto;
  padding: 0 20px;
}

.pricing-card {
  position: relative;
  border: 1px solid #e9e7ef;
  border-radius: 16px;
  padding: 32px;
  background: white;
  box-shadow: 0 12px 35px rgba(23, 32, 51, 0.06);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.pricing-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 18px 45px rgba(23, 32, 51, 0.09);
}

.pricing-card.popular {
  border: 2px solid #7c3aed;
  box-shadow: 0 15px 45px rgba(124, 58, 237, 0.12);
}

.popular-label {
  position: absolute;
  top: -13px;
  left: 50%;
  transform: translateX(-50%);
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  color: white;
  padding: 6px 15px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
  box-shadow: 0 5px 15px rgba(124, 58, 237, 0.22);
}


/* Plan icon */

.plan-icon {
  width: 46px;
  height: 46px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 17px;
  color: #7c3aed;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 12px;
}

.card-top h2 {
  margin: 0;
  font-size: 22px;
  color: #172033;
}

.card-top p {
  margin-top: 10px;
  color: #6b7280;
  font-size: 14px;
  line-height: 1.6;
  min-height: 45px;
}

.price {
  margin: 28px 0;
}

.price strong {
  color: #172033;
  font-size: 34px;
  letter-spacing: -1px;
}

.price span {
  color: #6b7280;
  font-size: 14px;
}


/* ================= BUTTON ================= */

.choose-btn {
  width: 100%;
  padding: 13px;
  border-radius: 9px;
  border: none;
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  color: white;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 7px 20px rgba(124, 58, 237, 0.18);
  transition: 0.2s;
}

.choose-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(124, 58, 237, 0.28);
}

.separator {
  height: 1px;
  background: #eeeeee;
  margin: 25px 0;
}


/* ================= FEATURES ================= */

ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

li {
  display: flex;
  align-items: center;
  gap: 9px;
  margin-bottom: 14px;
  color: #4b5563;
  font-size: 14px;
}

.check {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  flex-shrink: 0;
  border-radius: 50%;
  background: #f5f0ff;
  color: #7c3aed;
  font-size: 12px;
  font-weight: 700;
}


/* ================= INFORMATION ================= */

.information {
  background: linear-gradient(180deg, #faf9ff, #f8f7fc);
  border-top: 1px solid #eeeeee;
  padding: 48px 0;
}

.information-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 30px;
}

.info-box {
  display: flex;
  gap: 15px;
}

.info-icon {
  width: 42px;
  height: 42px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #7c3aed;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 11px;
}

.info-box h3 {
  margin: 0;
  font-size: 15px;
  color: #172033;
}

.info-box p {
  margin-top: 7px;
  color: #6b7280;
  font-size: 13px;
  line-height: 1.5;
}


/* ================= FOOTER ================= */

footer {
  border-top: 1px solid #e5e7eb;
  padding: 30px 0;
  background: white;
  flex-shrink: 0;
}

.footer-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.footer-content p {
  color: #6b7280;
  font-size: 13px;
}


/* ================= RESPONSIVE ================= */

@media (max-width: 850px) {

  .pricing-grid {
    grid-template-columns: 1fr;
    max-width: 500px;
  }

  .information-grid {
    grid-template-columns: 1fr;
  }

  .pricing-hero h1 {
    font-size: 38px;
  }
}


@media (max-width: 600px) {

  .nav-right span {
    display: none;
  }

  .pricing-hero {
    padding-top: 55px;
  }

  .pricing-hero h1 {
    font-size: 34px;
  }

  .pricing-hero p {
    font-size: 15px;
  }

  .footer-content {
    flex-direction: column;
    gap: 15px;
    text-align: center;
  }

  .logo-text {
    font-size: 20px;
  }
}

</style>