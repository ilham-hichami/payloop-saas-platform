<template>
  <div class="app">

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">
      <div class="container nav-content">

        <router-link to="/" class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </router-link>

        <nav>
          <a href="#features" @click.prevent="scrollTo('features')">
            Fonctionnalités
          </a>
          <a href="#how-it-works" @click.prevent="scrollTo('how-it-works')">
            Comment ça marche
          </a>
          <a href="#contact" @click.prevent="scrollTo('contact')">
            Contact
          </a>
        </nav>

        <div class="nav-actions">
          <button class="btn-login" @click="goToLogin">
            Se connecter
          </button>

          <button class="btn-primary" @click="goToPricing">
            Commencer
          </button>
        </div>

      </div>
    </header>


    <!-- ================= HERO ================= -->
    <main>

      <section class="hero">

        <div class="container hero-content">

          <div class="hero-text">

            <span class="badge">
              Gestion intelligente des paiements
            </span>

            <h1>
              Gérez vos abonnements
              <span>simplement.</span>
            </h1>

            <p>
              PAYLOOP aide les entreprises à gérer leurs clients,
              abonnements, paiements et factures depuis une seule plateforme.
            </p>

            <div class="hero-actions">

              <button
                class="btn-primary btn-large"
                @click="goToPricing"
              >
                Voir les offres
              </button>

              <button
                class="btn-secondary btn-large"
                @click="scrollToFeatures"
              >
                Découvrir PAYLOOP
              </button>

            </div>

            <div class="hero-info">
              <span>✓ Gestion des clients</span>
              <span>✓ Suivi des paiements</span>
              <span>✓ Factures</span>
            </div>

          </div>


          <!-- ================= DASHBOARD PREVIEW (Mini App) ================= -->
         <!-- ================= DASHBOARD PREVIEW (Real Dashboard) ================= -->
<div class="hero-dashboard">
  <div class="app-window">

    <!-- Browser-like top bar -->
    <div class="app-bar">
      <div class="app-dots">
        <span class="dot red"></span>
        <span class="dot yellow"></span>
        <span class="dot green"></span>
      </div>
      <div class="app-url">app.payloop.ma/dashboard</div>
      <div class="app-avatar">A</div>
    </div>

    <!-- App body — Real Dashboard Layout -->
    <div class="app-body">

      <!-- SIDEBAR (identique au vrai dashboard) -->
      <aside class="app-sidebar">

        <!-- LOGO -->
        <div class="sidebar-logo">
          <span class="logo-p">P</span>
          <span>PAYLOOP</span>
        </div>

        <!-- CURRENT PLAN -->
        <div class="sidebar-plan">
          <div class="plan-label-mini">Votre offre</div>
          <div class="plan-content-mini">
            <div class="plan-icon-mini">
              <svg viewBox="0 0 24 24">
                <path d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                <path d="M9 12l2 2 4-4" />
              </svg>
            </div>
            <div>
              <strong>Business</strong>
              <span>399 DH / mois</span>
            </div>
          </div>
        </div>

        <!-- MENU -->
        <nav class="sidebar-nav">
          <div class="sidebar-item active">
            <svg viewBox="0 0 24 24">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
            Dashboard
          </div>

          <div class="sidebar-item">
            <svg viewBox="0 0 24 24">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            Clients
          </div>

          <div class="sidebar-item">
            <svg viewBox="0 0 24 24">
              <path d="M3 12a9 9 0 0 1 15.5-6.2" />
              <path d="M21 12a9 9 0 0 1-15.5 6.2" />
              <path d="M18 3v4h-4" />
              <path d="M6 21v-4h4" />
            </svg>
            Abonnements
          </div>

          <div class="sidebar-item">
            <svg viewBox="0 0 24 24">
              <path d="M6 2h9l5 5v15H6z" />
              <path d="M14 2v6h6" />
              <path d="M9 13h6" />
              <path d="M9 17h6" />
            </svg>
            Factures
          </div>

          <div class="sidebar-item">
            <svg viewBox="0 0 24 24">
              <rect x="2" y="5" width="20" height="14" rx="2" />
              <path d="M2 10h20" />
              <path d="M6 15h4" />
            </svg>
            Paiements
          </div>

          <div class="sidebar-item">
            <svg viewBox="0 0 24 24">
              <path d="M4 19V9" />
              <path d="M10 19V5" />
              <path d="M16 19v-8" />
              <path d="M22 19H2" />
            </svg>
            Rapports
          </div>

          <div class="sidebar-item">
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="3" />
              <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.4 1.4-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V21h-2v-.09a1.7 1.7 0 0 0-1.03-1.56 1.7 1.7 0 0 0-1.88.34l-.06.06-1.4-1.4.06-.06A1.7 1.7 0 0 0 9.4 15a1.7 1.7 0 0 0-1.56-1.03H7v-2h.84A1.7 1.7 0 0 0 9.4 11a1.7 1.7 0 0 0-.34-1.88L9 9.06l1.4-1.4.06.06a1.7 1.7 0 0 0 1.88.34A1.7 1.7 0 0 0 13.37 6.5V6h2v.5a1.7 1.7 0 0 0 1.03 1.56 1.7 1.7 0 0 0 1.88-.34l.06-.06 1.4 1.4-.06.06A1.7 1.7 0 0 0 19.4 15z" />
            </svg>
            Paramètres
          </div>
        </nav>

      </aside>

      <!-- MAIN CONTENT (identique au vrai dashboard) -->
      <div class="app-content">

        <!-- HEADER -->
        <div class="content-header">
          <div>
            <span class="content-label">Espace entreprise</span>
            <h4>Bonjour, Ma Société</h4>
            <p>Bienvenue dans votre espace PAYLOOP.</p>
          </div>
          <div class="content-avatar">M</div>
        </div>

        <!-- STATS GRID -->
        <div class="mini-stats">

          <div class="mini-stat">
            <div class="mini-stat-top">
              <small>Clients</small>
              <div class="mini-icon">
                <svg viewBox="0 0 24 24">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                </svg>
              </div>
            </div>
            <strong>200</strong>
            <span class="mini-desc">Clients enregistrés</span>
          </div>

          <div class="mini-stat">
            <div class="mini-stat-top">
              <small>Abonnements</small>
              <div class="mini-icon">
                <svg viewBox="0 0 24 24">
                  <path d="M3 12a9 9 0 0 1 15.5-6.2" />
                  <path d="M21 12a9 9 0 0 1-15.5 6.2" />
                </svg>
              </div>
            </div>
            <strong>184</strong>
            <span class="mini-desc">Actifs</span>
          </div>

          <div class="mini-stat highlight">
            <div class="mini-stat-top">
              <small>Encaissé</small>
              <div class="mini-icon">
                <svg viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 7v10" />
                </svg>
              </div>
            </div>
            <strong>40 000 DH</strong>
            <span class="mini-desc">Ce mois</span>
          </div>

          <div class="mini-stat">
            <div class="mini-stat-top">
              <small>Impayés</small>
              <div class="mini-icon warning">
                <svg viewBox="0 0 24 24">
                  <path d="M12 3L2.5 20h19L12 3z" />
                  <path d="M12 9v5" />
                </svg>
              </div>
            </div>
            <strong>3 200 DH</strong>
            <span class="mini-desc">2 factures</span>
          </div>

        </div>

        <!-- MINI CHART -->
        <div class="mini-chart">
          <div class="chart-header">
            <span class="chart-label">Évolution des revenus</span>
            <span class="chart-period">6 derniers mois</span>
          </div>
          <div class="chart-bars">
            <div class="bar" style="height: 35%"></div>
            <div class="bar" style="height: 50%"></div>
            <div class="bar" style="height: 45%"></div>
            <div class="bar" style="height: 70%"></div>
            <div class="bar" style="height: 80%"></div>
            <div class="bar active" style="height: 95%"></div>
          </div>
          <div class="chart-labels">
            <span>Juil</span>
            <span>Août</span>
            <span>Sep</span>
            <span>Oct</span>
            <span>Nov</span>
            <span>Déc</span>
          </div>
        </div>

      </div>

    </div>

  </div>
</div>

        </div>

      </section>


      <!-- ================= FEATURES ================= -->
      <section
        id="features"
        class="features section"
      >

        <div class="container">

          <div class="section-title">

            <span class="badge">
              Fonctionnalités
            </span>

            <h2>
              Tout ce qu'il faut pour gérer<br />
              vos abonnements.
            </h2>

            <p>
              Une plateforme pensée pour simplifier la gestion quotidienne
              de votre entreprise.
            </p>

          </div>


          <div class="feature-grid">

            <div class="feature-card">

              <div class="feature-icon">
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
                  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                  <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                  <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
              </div>

              <h3>Gestion des clients</h3>

              <p>
                Centralisez toutes les informations de vos clients
                dans un seul espace.
              </p>

            </div>


            <div class="feature-card">

              <div class="feature-icon">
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
                  <rect x="3" y="5" width="18" height="14" rx="2" />
                  <path d="M3 10h18" />
                  <path d="M7 15h3" />
                </svg>
              </div>

              <h3>Suivi des paiements</h3>

              <p>
                Suivez facilement les paiements effectués,
                en attente ou en retard.
              </p>

            </div>


            <div class="feature-card">

              <div class="feature-icon">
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
                  <path d="M6 2h9l5 5v15H6z" />
                  <path d="M14 2v6h6" />
                  <path d="M9 13h6" />
                  <path d="M9 17h6" />
                </svg>
              </div>

              <h3>Facturation</h3>

              <p>
                Gérez vos factures et gardez une trace
                de chaque transaction.
              </p>

            </div>


            <div class="feature-card">

              <div class="feature-icon">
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

              <h3>Tableau de bord</h3>

              <p>
                Visualisez rapidement vos revenus,
                clients et abonnements.
              </p>

            </div>

          </div>

        </div>

      </section>


      <!-- ================= HOW IT WORKS ================= -->
      <section
        id="how-it-works"
        class="how-section section"
      >

        <div class="container">

          <div class="section-title">

            <span class="badge">
              Simple et rapide
            </span>

            <h2>
              Comment fonctionne PAYLOOP ?
            </h2>

          </div>


          <div class="steps">

            <div class="step">

              <div class="step-number">1</div>

              <h3>Créez votre entreprise</h3>

              <p>
                Configurez votre espace professionnel
                en quelques minutes.
              </p>

            </div>


            <div class="step">

              <div class="step-number">2</div>

              <h3>Ajoutez vos clients</h3>

              <p>
                Enregistrez vos clients et leurs
                informations d'abonnement.
              </p>

            </div>


            <div class="step">

              <div class="step-number">3</div>

              <h3>Suivez les paiements</h3>

              <p>
                PAYLOOP vous permet de suivre facilement
                l'état de chaque abonnement.
              </p>

            </div>

          </div>

        </div>

      </section>


      <!-- ================= CTA ================= -->
      <section class="cta-section">

        <div class="container cta">

          <div>

            <h2>
              Prêt à simplifier votre gestion ?
            </h2>

            <p>
              Choisissez l'abonnement adapté à votre entreprise.
            </p>

          </div>

          <button
            class="btn-white"
            @click="goToPricing"
          >
            Choisir mon abonnement
          </button>

        </div>

      </section>

    </main>


    <!-- ================= FOOTER ================= -->
    <footer
      id="contact"
      class="footer"
    >

      <div class="container footer-content">

        <router-link to="/" class="logo">
          <span class="logo-icon">P</span>
          <span class="logo-text">PAYLOOP</span>
        </router-link>

        <div class="footer-links">
          <a href="#features" @click.prevent="scrollTo('features')">
            Fonctionnalités
          </a>
          <a href="#how-it-works" @click.prevent="scrollTo('how-it-works')">
            Comment ça marche
          </a>
          <a href="#contact" @click.prevent="scrollTo('contact')">
            Contact
          </a>
        </div>

      </div>


      <div class="copyright">
        © 2026 PAYLOOP. Tous droits réservés.
      </div>

    </footer>

  </div>
</template>


<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

function goToPricing() {
  router.push('/pricing')
}

function goToLogin() {
  router.push('/login')
}

function scrollTo(id) {
  const el = document.getElementById(id)
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'start' })
  }
}

function scrollToFeatures() {
  scrollTo('features')
}
</script>


<style scoped>

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: Inter, Arial, sans-serif;
  background: #ffffff;
  color: #172033;
}

button {
  font-family: inherit;
  cursor: pointer;
  border: none;
}

a {
  text-decoration: none;
  color: inherit;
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

nav {
  display: flex;
  gap: 32px;
}

nav a {
  font-size: 14px;
  color: #6b7280;
  transition: 0.2s;
  cursor: pointer;
}

nav a:hover {
  color: #7c3aed;
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 12px;
}


/* ================= BUTTONS ================= */

.btn-primary {
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  color: white;
  padding: 11px 20px;
  border-radius: 9px;
  font-weight: 600;
  box-shadow: 0 7px 20px rgba(124, 58, 237, 0.18);
  transition: 0.2s;
}

.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(124, 58, 237, 0.28);
}

.btn-login {
  background: white;
  color: #7c3aed;
  border: 1px solid #ddd6fe;
  padding: 9px 17px;
  border-radius: 8px;
  font-weight: 600;
  transition: 0.2s;
}

.btn-login:hover {
  background: #f5f0ff;
  border-color: #c4b5fd;
}

.btn-secondary {
  background: white;
  color: #7c3aed;
  border: 1px solid #ddd6fe;
  padding: 11px 20px;
  border-radius: 9px;
  font-weight: 600;
  transition: 0.2s;
}

.btn-secondary:hover {
  background: #f5f0ff;
}

.btn-large {
  padding: 14px 22px;
}


/* ================= HERO ================= */

.hero {
  padding: 90px 0;
  background:
    radial-gradient(
      circle at 20% 10%,
      rgba(124, 58, 237, 0.07),
      transparent 28%
    ),
    radial-gradient(
      circle at 80% 30%,
      rgba(139, 92, 246, 0.06),
      transparent 28%
    ),
    #ffffff;
}

.hero-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 70px;
  align-items: center;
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
  margin-bottom: 20px;
}

.hero h1 {
  font-size: 56px;
  line-height: 1.08;
  letter-spacing: -2px;
  max-width: 600px;
  color: #172033;
}

.hero h1 span {
  color: #7c3aed;
}

.hero-text > p {
  margin-top: 25px;
  max-width: 540px;
  font-size: 18px;
  line-height: 1.7;
  color: #6b7280;
}

.hero-actions {
  display: flex;
  gap: 12px;
  margin-top: 32px;
}

.hero-info {
  display: flex;
  gap: 20px;
  margin-top: 25px;
  font-size: 13px;
  color: #7c3aed;
  font-weight: 500;
}


/* ================= DASHBOARD PREVIEW ================= */

/* ================= DASHBOARD PREVIEW ================= */

.hero-dashboard {
  display: flex;
  justify-content: center;
  perspective: 1400px;
}

.app-window {
  width: 100%;
  max-width: 620px;
  background: #ffffff;
  border-radius: 14px;
  border: 1px solid #e9e7ef;
  box-shadow: 0 35px 80px rgba(124, 58, 237, 0.18);
  overflow: hidden;
  transform: rotateY(-4deg) rotateX(1deg);
  transition: transform 0.5s;
}

.app-window:hover {
  transform: rotateY(0deg) rotateX(0deg);
}

/* Top bar */
.app-bar {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 11px 16px;
  background: #faf9ff;
  border-bottom: 1px solid #eeeafd;
}

.app-dots { display: flex; gap: 6px; }

.dot { width: 10px; height: 10px; border-radius: 50%; }
.dot.red { background: #ff5f57; }
.dot.yellow { background: #febc2e; }
.dot.green { background: #28c840; }

.app-url {
  flex: 1;
  text-align: center;
  font-size: 10px;
  color: #9ca3af;
  background: #ffffff;
  padding: 4px 10px;
  border-radius: 5px;
  border: 1px solid #eeeafd;
}

.app-avatar {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: 700;
}

/* Body */
.app-body {
  display: grid;
  grid-template-columns: 155px 1fr;
  min-height: 380px;
}

/* ========= SIDEBAR ========= */
.app-sidebar {
  background: #faf9ff;
  padding: 14px 10px;
  border-right: 1px solid #eeeafd;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.sidebar-logo {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 800;
  color: #172033;
  padding: 0 6px;
  margin-bottom: 4px;
}

.logo-p {
  width: 22px;
  height: 22px;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  font-weight: 800;
  box-shadow: 0 4px 10px rgba(124, 58, 237, 0.22);
}

/* Plan mini */
.sidebar-plan {
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 8px;
  padding: 8px;
  margin-bottom: 4px;
}

.plan-label-mini {
  font-size: 8px;
  color: #9ca3af;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  margin-bottom: 5px;
}

.plan-content-mini {
  display: flex;
  align-items: center;
  gap: 6px;
}

.plan-icon-mini {
  width: 22px;
  height: 22px;
  border-radius: 6px;
  background: #ffffff;
  color: #7c3aed;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.plan-icon-mini svg {
  width: 12px;
  height: 12px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.plan-content-mini strong {
  display: block;
  font-size: 10px;
  color: #172033;
}

.plan-content-mini span {
  display: block;
  font-size: 8px;
  color: #7c3aed;
  margin-top: 1px;
}

/* Menu */
.sidebar-nav {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.sidebar-item {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 7px 8px;
  border-radius: 6px;
  font-size: 10px;
  color: #6b7280;
  cursor: pointer;
  transition: 0.2s;
}

.sidebar-item svg {
  width: 13px;
  height: 13px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
  flex-shrink: 0;
}

.sidebar-item.active {
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  color: #ffffff;
  font-weight: 700;
  box-shadow: 0 4px 10px rgba(124, 58, 237, 0.25);
}

/* ========= CONTENT ========= */
.app-content {
  padding: 16px 18px;
  display: flex;
  flex-direction: column;
  gap: 14px;
}

/* Header */
.content-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 12px;
  border-bottom: 1px solid #f3f4f6;
}

.content-label {
  display: inline-block;
  font-size: 8px;
  color: #7c3aed;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  padding: 2px 7px;
  border-radius: 10px;
  font-weight: 600;
  margin-bottom: 3px;
}

.content-header h4 {
  margin: 0;
  font-size: 13px;
  color: #172033;
}

.content-header p {
  margin: 3px 0 0;
  font-size: 9px;
  color: #9ca3af;
}

.content-avatar {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 700;
  box-shadow: 0 4px 10px rgba(124, 58, 237, 0.22);
}

/* Stats */
.mini-stats {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 8px;
}

.mini-stat {
  background: #faf9ff;
  border: 1px solid #eeeafd;
  border-radius: 8px;
  padding: 8px 10px;
}

.mini-stat.highlight {
  background: linear-gradient(135deg, #f5f0ff, #ede9fe);
  border-color: #ddd6fe;
}

.mini-stat-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 4px;
}

.mini-stat small {
  font-size: 8px;
  color: #6b7280;
  font-weight: 500;
}

.mini-icon {
  width: 18px;
  height: 18px;
  border-radius: 5px;
  background: #f5f0ff;
  color: #7c3aed;
  display: flex;
  align-items: center;
  justify-content: center;
}

.mini-icon svg {
  width: 10px;
  height: 10px;
  fill: none;
  stroke: currentColor;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.mini-icon.warning {
  background: #fef3c7;
  color: #b45309;
}

.mini-stat strong {
  display: block;
  font-size: 14px;
  color: #172033;
  font-weight: 800;
}

.mini-desc {
  display: block;
  font-size: 8px;
  color: #9ca3af;
  margin-top: 2px;
}

/* Chart */
.mini-chart {
  background: #faf9ff;
  border: 1px solid #eeeafd;
  border-radius: 8px;
  padding: 10px;
}

.chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.chart-label {
  font-size: 9px;
  color: #172033;
  font-weight: 600;
}

.chart-period {
  font-size: 8px;
  color: #9ca3af;
}

.chart-bars {
  display: flex;
  align-items: flex-end;
  gap: 4px;
  height: 55px;
}

.bar {
  flex: 1;
  background: #ede9fe;
  border-radius: 3px 3px 0 0;
  min-height: 8px;
  transition: 0.2s;
}

.bar.active {
  background: linear-gradient(180deg, #9147ff, #7c3aed);
  box-shadow: 0 3px 8px rgba(124, 58, 237, 0.30);
}

.chart-labels {
  display: flex;
  justify-content: space-between;
  margin-top: 6px;
  font-size: 7px;
  color: #9ca3af;
}

/* ================= SECTIONS ================= */

.section {
  padding: 100px 0;
}

.section-title {
  text-align: center;
  max-width: 650px;
  margin: 0 auto 60px;
}

.section-title h2 {
  font-size: 38px;
  letter-spacing: -1px;
  color: #172033;
}

.section-title p {
  color: #6b7280;
  margin-top: 15px;
  line-height: 1.7;
}


/* ================= FEATURES ================= */

.feature-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.feature-card {
  border: 1px solid #e9e7ef;
  border-radius: 14px;
  padding: 25px;
  background: white;
  transition: 0.2s;
}

.feature-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(124, 58, 237, 0.08);
  border-color: #e9ddff;
}

.feature-icon {
  width: 46px;
  height: 46px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #7c3aed;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 12px;
  margin-bottom: 18px;
}

.feature-card h3 {
  margin-bottom: 10px;
  color: #172033;
  font-size: 16px;
}

.feature-card p {
  color: #6b7280;
  line-height: 1.6;
  font-size: 13px;
}


/* ================= HOW IT WORKS ================= */

.how-section {
  background:
    linear-gradient(180deg, #faf9ff, #f8f7fc);
  border-top: 1px solid #eeeeee;
  border-bottom: 1px solid #eeeeee;
}

.steps {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 30px;
}

.step {
  text-align: center;
}

.step-number {
  width: 45px;
  height: 45px;
  margin: 0 auto 20px;
  border-radius: 50%;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  box-shadow: 0 8px 20px rgba(124, 58, 237, 0.22);
}

.step h3 {
  color: #172033;
  font-size: 17px;
}

.step p {
  margin-top: 10px;
  color: #6b7280;
  line-height: 1.6;
  font-size: 14px;
}


/* ================= CTA ================= */

.cta-section {
  padding: 70px 0;
}

.cta {
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  border-radius: 18px;
  padding: 50px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 20px 50px rgba(124, 58, 237, 0.22);
}

.cta h2 {
  font-size: 28px;
  letter-spacing: -0.5px;
}

.cta p {
  margin-top: 10px;
  color: rgba(255, 255, 255, 0.85);
}

.btn-white {
  background: white;
  color: #7c3aed;
  padding: 13px 22px;
  border-radius: 9px;
  font-weight: 600;
  box-shadow: 0 7px 20px rgba(0, 0, 0, 0.12);
  transition: 0.2s;
}

.btn-white:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
}


/* ================= FOOTER ================= */

.footer {
  border-top: 1px solid #e5e7eb;
  padding-top: 50px;
}

.footer-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 40px;
}

.footer-links {
  display: flex;
  gap: 25px;
  color: #6b7280;
  font-size: 14px;
}

.footer-links a {
  cursor: pointer;
  transition: 0.2s;
}

.footer-links a:hover {
  color: #7c3aed;
}

.copyright {
  text-align: center;
  border-top: 1px solid #e5e7eb;
  padding: 20px;
  color: #9ca3af;
  font-size: 13px;
}


/* ================= RESPONSIVE ================= */

@media (max-width: 900px) {

  nav {
    display: none;
  }

  .hero-content {
    grid-template-columns: 1fr;
    gap: 40px;
  }

  .feature-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .hero h1 {
    font-size: 45px;
  }

}


@media (max-width: 600px) {

  .nav-actions .btn-login {
    display: none;
  }

  .hero {
    padding: 60px 0;
  }

  .hero h1 {
    font-size: 38px;
  }

  .hero-actions,
  .hero-info {
    flex-direction: column;
  }

  .stats,
  .feature-grid,
  .steps {
    grid-template-columns: 1fr;
  }

  .cta {
    flex-direction: column;
    align-items: flex-start;
    gap: 25px;
    padding: 30px;
  }

  .footer-content {
    flex-direction: column;
    gap: 25px;
    text-align: center;
  }

  .footer-links {
    flex-direction: column;
    gap: 12px;
  }

  /* ✅ Mini App sur mobile */
  .app-body {
    grid-template-columns: 100px 1fr;
  }

  .app-sidebar {
    padding: 12px 6px;
  }

  .sidebar-item {
    font-size: 9px;
    padding: 6px 5px;
  }

  .sidebar-logo {
    font-size: 9px;
  }

  .app-content {
    padding: 12px;
  }

  .mini-stats {
    grid-template-columns: 1fr;
  }

}

</style>