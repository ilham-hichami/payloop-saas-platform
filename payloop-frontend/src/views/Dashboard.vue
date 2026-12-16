<template>
  <div class="dashboard">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

      <!-- LOGO -->
      <!-- LOGO -->
<div class="logo">
  <span class="logo-icon">P</span>
  <div class="logo-text-wrapper">
    <span class="logo-text">PAYLOOP</span>
    <span class="logo-slogan">YOUR BUSINESS, IN ONE LOOP</span>
  </div>
</div>
      <!-- PLAN -->
      <div class="current-plan">
        <div class="plan-label">Votre offre</div>
        <div class="plan-content">
          <div class="plan-icon-small">
            <svg viewBox="0 0 24 24">
              <path d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
              <path d="M9 12l2 2 4-4" />
            </svg>
          </div>
          <div>
            <strong>{{ planName }}</strong>
            <span>{{ planPrice }} DH / mois</span>
          </div>
        </div>
      </div>

      <!-- MENU -->
      <nav class="menu">

        <button class="menu-item" :class="{ active: activePage === 'dashboard' }" @click="activePage = 'dashboard'">
          <svg viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
          </svg>
          <span>Dashboard</span>
        </button>

        <button class="menu-item" :class="{ active: activePage === 'clients' }" @click="activePage = 'clients'">
          <svg viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
          </svg>
          <span>Clients</span>
        </button>

        <button class="menu-item" :class="{ active: activePage === 'subscriptions' }" @click="activePage = 'subscriptions'">
          <svg viewBox="0 0 24 24">
            <path d="M3 12a9 9 0 0 1 15.5-6.2" />
            <path d="M21 12a9 9 0 0 1-15.5 6.2" />
            <path d="M18 3v4h-4" />
            <path d="M6 21v-4h4" />
          </svg>
          <span>Abonnements</span>
        </button>

        <button class="menu-item" :class="{ active: activePage === 'invoices' }" @click="activePage = 'invoices'">
          <svg viewBox="0 0 24 24">
            <path d="M6 2h9l5 5v15H6z" />
            <path d="M14 2v6h6" />
            <path d="M9 13h6" />
            <path d="M9 17h6" />
          </svg>
          <span>Factures</span>
        </button>

        <button class="menu-item" :class="{ active: activePage === 'payments' }" @click="activePage = 'payments'">
          <svg viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <path d="M2 10h20" />
            <path d="M6 15h4" />
          </svg>
          <span>Paiements</span>
        </button>

        <button v-if="canAdvancedReports" class="menu-item" :class="{ active: activePage === 'reports' }" @click="activePage = 'reports'">
          <svg viewBox="0 0 24 24">
            <path d="M4 19V9" />
            <path d="M10 19V5" />
            <path d="M16 19v-8" />
            <path d="M22 19H2" />
          </svg>
          <span>Rapports</span>
        </button>

        <button
          v-if="canNotifications"
          class="menu-item"
          :class="{ active: activePage === 'notifications' }"
          @click="activePage = 'notifications'"
        >
          <svg viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M13.7 21a2 2 0 0 1-3.4 0" />
          </svg>
          <span>Notifications</span>

          <span v-if="unreadCount > 0" class="notif-badge">
            {{ unreadCount }}
          </span>
        </button>
              
        <button class="menu-item" :class="{ active: activePage === 'settings' }" @click="activePage = 'settings'">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="3" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.4 1.4-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V21h-2v-.09a1.7 1.7 0 0 0-1.03-1.56 1.7 1.7 0 0 0-1.88.34l-.06.06-1.4-1.4.06-.06A1.7 1.7 0 0 0 9.4 15a1.7 1.7 0 0 0-1.56-1.03H7v-2h.84A1.7 1.7 0 0 0 9.4 11a1.7 1.7 0 0 0-.34-1.88L9 9.06l1.4-1.4.06.06a1.7 1.7 0 0 0 1.88.34A1.7 1.7 0 0 0 13.37 6.5V6h2v.5a1.7 1.7 0 0 0 1.03 1.56 1.7 1.7 0 0 0 1.88-.34l.06-.06 1.4 1.4-.06.06A1.7 1.7 0 0 0 19.4 15z" />
          </svg>
          <span>Paramètres</span>
        </button>

      </nav>

      <!-- LOGOUT -->
      <div class="sidebar-bottom">
        <button class="logout-btn" @click="logout">
          <svg viewBox="0 0 24 24">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <path d="M16 17l5-5-5-5" />
            <path d="M21 12H9" />
          </svg>
          <span>Se déconnecter</span>
        </button>
      </div>

    </aside>


    <!-- ================= MAIN ================= -->
    <main class="main-content">

      <!-- ✅ BANNIÈRE EXPIRATION (expiring soon) -->
      <div v-if="subscriptionStatus === 'expiring_soon'" class="banner banner-warning">
        <div class="banner-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 3L2.5 20h19L12 3z" />
            <path d="M12 9v5" />
            <circle cx="12" cy="17" r=".7" />
          </svg>
        </div>
        <div class="banner-text">
          <strong>Votre abonnement expire dans {{ daysRemaining }} jour(s)</strong>
          <p>Renouvelez maintenant pour éviter toute interruption de service.</p>
        </div>
        <button class="banner-btn" @click="goToRenewal" :disabled="renewing">
          {{ renewing ? 'Chargement…' : 'Renouveler' }}
        </button>
      </div>

      <!-- ❌ BANNIÈRE EXPIRÉ (expired) -->
      <div v-if="subscriptionStatus === 'expired'" class="banner banner-danger">
        <div class="banner-icon">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" />
            <path d="M15 9l-6 6" />
            <path d="M9 9l6 6" />
          </svg>
        </div>
        <div class="banner-text">
          <strong>Votre abonnement a expiré</strong>
          <p>Accès limité. Renouvelez pour continuer à utiliser PAYLOOP.</p>
        </div>
        <button class="banner-btn" @click="goToRenewal" :disabled="renewing">
          {{ renewing ? 'Chargement…' : 'Renouveler maintenant' }}
        </button>
      </div>


      <!-- HEADER (uniquement dashboard) -->
      <header
        v-if="activePage === 'dashboard'"
        class="top-header"
      >
        <div>
          <div class="page-label">Espace entreprise</div>
          <h1>Bonjour, {{ companyName }}</h1>
          <p>Bienvenue dans votre espace PAYLOOP.</p>
        </div>

        <div class="header-right">
          <button
            class="dark-toggle"
            :class="{ rotating }"
            @click="toggleDark"
            :title="isDark ? 'Mode clair' : 'Mode sombre'"
          >
            <svg v-if="!isDark" viewBox="0 0 24 24">
              <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
            </svg>
            <svg v-else viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="5" />
              <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
            </svg>
          </button>
          <div class="profile">
            <div class="profile-avatar">{{ companyInitial }}</div>
            <div>
              <strong>{{ companyName }}</strong>
              <span>{{ userEmail }}</span>
            </div>
          </div>
        </div>
      </header>


      <!-- ================= DASHBOARD ================= -->
      <section v-if="activePage === 'dashboard'">

        <!-- STATISTICS -->
        <div class="stats-grid">

          <div class="stat-card">
            <div class="stat-top">
              <div>
                <span class="stat-title">Clients</span>
                <h2>{{ stats.clients }}</h2>
              </div>
              <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                  <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                  <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
              </div>
            </div>
            <p class="stat-description">Clients enregistrés</p>
          </div>

          <div class="stat-card">
            <div class="stat-top">
              <div>
                <span class="stat-title">Abonnements</span>
                <h2>{{ stats.subscriptions }}</h2>
              </div>
              <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                  <path d="M3 12a9 9 0 0 1 15.5-6.2" />
                  <path d="M21 12a9 9 0 0 1-15.5 6.2" />
                  <path d="M18 3v4h-4" />
                  <path d="M6 21v-4h4" />
                </svg>
              </div>
            </div>
            <p class="stat-description">Abonnements actifs</p>
          </div>

          <div class="stat-card">
            <div class="stat-top">
              <div>
                <span class="stat-title">Encaissé</span>
                <h2>{{ formatMoney(stats.collected) }}</h2>
              </div>
              <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 7v10" />
                  <path d="M15 9.5c-.5-1-1.5-1.5-3-1.5-1.7 0-3 1-3 2.3 0 3.2 6 1.5 6 4.5 0 1.3-1.2 2.2-3 2.2-1.5 0-2.6-.5-3.2-1.5" />
                </svg>
              </div>
            </div>
            <p class="stat-description">Total des paiements reçus</p>
          </div>

          <div class="stat-card">
            <div class="stat-top">
              <div>
                <span class="stat-title">Impayés</span>
                <h2>{{ formatMoney(stats.unpaid) }}</h2>
              </div>
              <div class="stat-icon warning">
                <svg viewBox="0 0 24 24">
                  <path d="M12 3L2.5 20h19L12 3z" />
                  <path d="M12 9v5" />
                  <circle cx="12" cy="17" r=".7" />
                </svg>
              </div>
            </div>
            <p class="stat-description">
              {{ stats.unpaidInvoices }} facture(s) impayée(s)
            </p>
          </div>

        </div>


        <!-- EMPTY -->
        <div v-if="isDashboardEmpty" class="welcome-card">
          <div class="welcome-icon">
            <svg viewBox="0 0 24 24">
              <path d="M12 3l2.5 5.5L20 10l-5.5 2.5L12 18l-2.5-5.5L4 10l5.5-1.5L12 3z" />
              <path d="M19 3v4" />
              <path d="M17 5h4" />
            </svg>
          </div>
          <h2>Votre espace est prêt !</h2>
          <p>Votre espace PAYLOOP vient d'être créé. Commencez par ajouter vos clients, abonnements et factures.</p>
          <div class="welcome-actions">
            <button class="primary-btn" @click="activePage = 'clients'">Ajouter mon premier client</button>
            <button class="secondary-btn" @click="activePage = 'settings'">Configurer mon entreprise</button>
          </div>
        </div>


        <!-- DATA -->
        <div v-else class="dashboard-grid">

          <div class="dashboard-card">
            <div class="card-header">
              <div>
                <h3>Évolution des revenus</h3>
                <p>{{ period }}</p>
              </div>
              <select v-model="period">
                <option>6 derniers mois</option>
                <option>12 derniers mois</option>
              </select>
            </div>

            <LineChart
              :labels="revenueLabels"
              :datasets="revenueDatasets"
            />
          </div>


          <div class="dashboard-card">
            <div class="card-header">
              <div>
                <h3>État des factures</h3>
                <p>Vue globale</p>
              </div>
            </div>

            <DoughnutChart
              :labels="invoiceChartLabels"
              :datasets="invoiceChartDatasets"
            />
          </div>


          <div class="dashboard-card">
            <div class="card-header">
              <div>
                <h3>Nouveaux clients</h3>
                <p>Par mois</p>
              </div>
            </div>

            <BarChart
              :labels="clientsLabels"
              :datasets="clientsDatasets"
            />
          </div>


          <div class="dashboard-card large-card">
            <div class="card-header">
              <div>
                <h3>Factures récentes</h3>
                <p>Dernières factures créées</p>
              </div>
              <button class="link-btn" @click="activePage = 'invoices'">Voir tout</button>
            </div>

            <div v-if="recentInvoices.length > 0" class="table-container">
              <table>
                <thead>
                  <tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Statut</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="invoice in recentInvoices" :key="invoice.id">
                    <td>{{ invoice.number }}</td>
                    <td>{{ invoice.client }}</td>
                    <td>{{ invoice.date }}</td>
                    <td>{{ formatMoney(invoice.amount) }}</td>
                    <td>
                      <span class="status" :class="invoice.statusClass">
                        {{ invoice.status }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div v-else class="empty-section">
              <div class="empty-icon">
                <svg viewBox="0 0 24 24">
                  <path d="M6 2h9l5 5v15H6z" />
                  <path d="M14 2v6h6" />
                  <path d="M9 13h6" />
                  <path d="M9 17h6" />
                </svg>
              </div>
              <h4>Aucune facture</h4>
              <p>Les factures que vous créerez apparaîtront ici.</p>
            </div>
          </div>

        </div>

      </section>


      <!-- ================= OTHER PAGES ================= -->
      <section v-else>

        <Clients      v-if="activePage === 'clients'" />
        <Abonnements  v-else-if="activePage === 'subscriptions'" />
        <Factures     v-else-if="activePage === 'invoices'" />
        <Paiements    v-else-if="activePage === 'payments'" />
        <Rapports     v-else-if="activePage === 'reports'" />
        <Notifications  v-else-if="activePage === 'notifications'" /> 
        <Parametres v-else-if="activePage === 'settings'" />

        <div v-else class="page-placeholder">
          <div class="placeholder-icon">
            <svg viewBox="0 0 24 24">
              <path d="M12 3l9 16H3L12 3z" />
              <path d="M12 9v4" />
              <circle cx="12" cy="16.5" r=".7" />
            </svg>
          </div>
          <h2>{{ pageTitle }}</h2>
          <p>Cette section sera disponible prochainement.</p>
        </div>

      </section>

    </main>

  </div>
</template>


<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

import Clients       from './Clients.vue'
import Abonnements   from './Abonnements.vue'
import Factures      from './Factures.vue'
import Paiements     from './Paiements.vue'
import LineChart     from '@/components/LineChart.vue'
import DoughnutChart from '@/components/DoughnutChart.vue'
import BarChart      from '@/components/BarChart.vue'
import api           from '@/api/axios'
import Rapports      from './Rapports.vue'
import Notifications from './Notifications.vue'
import Parametres    from './Parametres.vue'
import { useDarkMode } from '@/composables/useDarkMode'

const { isDark, toggle: toggleDarkRaw, init: initDark } = useDarkMode()

const router = useRouter()

const rotating = ref(false)

function toggleDark() {
  rotating.value = true
  toggleDarkRaw()

  setTimeout(() => {
    rotating.value = false
  }, 500)
}

/* =====================================================
   STATE
===================================================== */
const activePage = ref('dashboard')
const period     = ref('6 derniers mois')

const user = ref(
  JSON.parse(localStorage.getItem('user') || '{}')
)

/* =====================================================
   USER
===================================================== */
const companyName = computed(() => {
  return (
    user.value.company?.name ||
    user.value.company_name ||
    user.value.name ||
    'Votre entreprise'
  )
})

const userEmail = computed(() => {
  return user.value.email || 'email@entreprise.ma'
})

const companyInitial = computed(() => {
  return companyName.value.charAt(0).toUpperCase()
})

/* =====================================================
   PLAN
===================================================== */
const planId = computed(() => {
  return Number(
    user.value.plan?.id ||
    user.value.subscription?.plan_id ||
    0
  )
})

const planName = computed(() => {
  return user.value.plan?.name || 'Starter'
})

const planPrice = computed(() => {
  return Number(user.value.plan?.price || 99)
})

const planLevel = computed(() => {
  const price = Number(user.value.plan?.price || 0)

  if (price >= 399) return 3   // Business
  return 1                     // Starter
})

const canAdvancedReports    = computed(() => planLevel.value >= 3)
const canNotifications      = computed(() => planLevel.value >= 3)
const canMultiUsers         = computed(() => planLevel.value >= 3)
const canAdvancedManagement = computed(() => planLevel.value >= 3)

/* =====================================================
   ✅ SUBSCRIPTION STATUS (Renewal)
===================================================== */
const subscriptionStatus = computed(() => {
  return user.value.subscription_status || 'active'
})

const daysRemaining = computed(() => {
  return Number(user.value.days_remaining || 0)
})

const subscriptionEndDate = computed(() => {
  return user.value.subscription_end_date || null
})

const renewing = ref(false)

async function goToRenewal() {
  renewing.value = true
  try {
    const { data } = await api.post('/subscription/renew')

    router.push({
      path: '/payment',
      query: {
        invoice_id: data.invoice_id,
        plan:       data.plan_name,
        price:      data.amount,
        from:       'renewal',
      }
    })
  } catch (e) {
    console.error(e)
    alert(e.response?.data?.message || 'Erreur lors du renouvellement')
  } finally {
    renewing.value = false
  }
}

/* =====================================================
   STATS
===================================================== */
const stats = ref({
  clients:        0,
  subscriptions:  0,
  collected:      0,
  unpaid:         0,
  unpaidInvoices: 0,
})

const invoiceStats = ref({
  paid:      0,
  pending:   0,
  late:      0,
  cancelled: 0,
})

const recentInvoices = ref([])
const lateClients    = ref([])

/* =====================================================
   CHARTS DATA
===================================================== */
const revenueLabels = ref([])
const revenueDatasets = ref([
  {
    label: 'Revenus',
    data: [],
    color: '#7c3aed',
    bg: 'rgba(124, 58, 237, 0.08)',
  },
])

const invoiceChartLabels = ref(['Payées', 'En attente', 'En retard', 'Annulées'])
const invoiceChartDatasets = ref([
  {
    label: 'Factures',
    data: [0, 0, 0, 0],
  },
])

const clientsLabels = ref([])
const clientsDatasets = ref([
  {
    label: 'Nouveaux clients',
    data: [],
    color: '#7c3aed',
  },
])

/* =====================================================
   EMPTY DASHBOARD
===================================================== */
const isDashboardEmpty = computed(() => {
  return (
    stats.value.clients === 0 &&
    stats.value.subscriptions === 0 &&
    stats.value.collected === 0 &&
    stats.value.unpaid === 0 &&
    recentInvoices.value.length === 0 &&
    lateClients.value.length === 0
  )
})

/* =====================================================
   PAGE TITLE
===================================================== */
const pageTitle = computed(() => {
  const titles = {
    clients:       'Clients',
    subscriptions: 'Abonnements',
    invoices:      'Factures',
    payments:      'Paiements',
    reports:       'Rapports avancés',
    notifications: 'Notifications',
    users:         'Utilisateurs',
    advanced:      'Gestion avancée',
    settings:      'Paramètres',
  }
  return titles[activePage.value] || 'Dashboard'
})

/* =====================================================
   MONEY
===================================================== */
function formatMoney(amount) {
  return new Intl.NumberFormat('fr-MA', {
    maximumFractionDigits: 0
  }).format(Number(amount || 0)) + ' DH'
}

/* =====================================================
   LOAD USER
===================================================== */
async function loadUser() {
  const token = localStorage.getItem('token')
  if (!token) { router.push('/login'); return }

  try {
    const { data } = await api.get('/me')

    console.log('USER /ME:', data)

    user.value = {
      ...data.user,
      company:      data.company,
      plan:         data.plan,
      subscription: data.subscription,
    }

    localStorage.setItem('user', JSON.stringify(user.value))

  } catch (error) {
    if (error.response?.status === 401) { logout(); return }
    console.error('Erreur /me :', error)
  }
}

/* =====================================================
   FETCH DASHBOARD STATS
===================================================== */
async function fetchDashboardStats() {
  try {
    const { data } = await api.get('/dashboard/stats')

    console.log('📊 Dashboard stats:', data)

    stats.value = {
      clients:        data.stats.clients        || 0,
      subscriptions:  data.stats.subscriptions  || 0,
      collected:      data.stats.collected      || 0,
      unpaid:         data.stats.unpaid         || 0,
      unpaidInvoices: data.stats.unpaidInvoices || 0,
    }

    revenueLabels.value = data.revenue.labels
    revenueDatasets.value[0].data = data.revenue.data

    invoiceChartDatasets.value[0].data = [
      data.invoiceStats.paid,
      data.invoiceStats.pending,
      data.invoiceStats.late,
      data.invoiceStats.cancelled,
    ]

    clientsLabels.value = data.clientsPerMonth.labels
    clientsDatasets.value[0].data = data.clientsPerMonth.data

    recentInvoices.value = data.recentInvoices || []

  } catch (error) {
    console.error('❌ Erreur fetch dashboard stats:', error)
  }
}

/* =====================================================
   LOGOUT
===================================================== */
function logout() {
  localStorage.removeItem('token')
  localStorage.removeItem('user')
  router.push('/login')
}

/* =====================================================
   UNREAD NOTIFICATIONS
===================================================== */
const unreadCount = ref(0)

async function fetchUnreadCount() {
  try {
    const { data } = await api.get('/notifications')
    unreadCount.value = data.unread_count || 0
  } catch (e) {
    console.error('Erreur notif count:', e)
  }
}

/* =====================================================
   INIT
===================================================== */
onMounted(() => {
  initDark() 
  loadUser()
  fetchDashboardStats()
  fetchUnreadCount()

  setInterval(fetchUnreadCount, 60000)
})
</script>


<style scoped>

* {
  box-sizing: border-box;
}

/* =====================================================
   PAGE
===================================================== */
.dashboard {
  min-height: 100vh;
  display: flex;
  background: var(--bg-primary);
  color: var(--text-primary);
  font-family: Arial, Helvetica, sans-serif;
  transition: background 0.3s, color 0.3s;
}

/* =====================================================
   SIDEBAR
===================================================== */
.sidebar {
  width: 260px;
  min-height: 100vh;
  background: var(--bg-secondary);
  border-right: 1px solid var(--border-color);
  display: flex;
  flex-direction: column;
  padding: 24px 16px;
  position: sticky;
  top: 0;
  height: 100vh;
  transition: background 0.3s, border-color 0.3s;
}

/* LOGO */
/* =====================================================
   LOGO
===================================================== */
.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 8px 18px;
  margin-bottom: 18px;
  border-bottom: 1px solid var(--border-color);
}

.logo-icon {
  width: 38px;
  height: 38px;
  min-width: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #9147ff, #7c3aed);
  color: white;
  border-radius: 10px;
  font-size: 20px;
  font-weight: 800;
  box-shadow: 0 7px 18px rgba(124, 58, 237, 0.28);
}

.logo-text-wrapper {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.logo-text {
  font-size: 18px;
  font-weight: 800;
  letter-spacing: -0.5px;
  color: var(--text-primary);
  line-height: 1.1;
}

.logo-slogan {
  font-size: 7.5px;
  font-weight: 600;
  color: var(--text-muted);
  letter-spacing: 0.4px;
  text-transform: uppercase;
  margin-top: 3px;
  opacity: 0.85;
  white-space: nowrap;
}
/* =====================================================
   COMPANY
===================================================== */
.company-box {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: var(--bg-tertiary);
  border: 1px solid var(--accent-border);
  border-radius: 12px;
  margin-bottom: 14px;
  transition: background 0.3s, border-color 0.3s;
}

.company-avatar,
.profile-avatar {
  width: 42px;
  height: 42px;
  min-width: 42px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent-light), var(--accent));
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  box-shadow: 0 5px 14px rgba(124, 58, 237, 0.16);
}

.company-info {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.company-info strong {
  font-size: 14px;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.company-info span {
  font-size: 11px;
  color: var(--text-secondary);
  margin-top: 3px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* =====================================================
   CURRENT PLAN
===================================================== */
.current-plan {
  background: var(--bg-tertiary);
  border: 1px solid var(--accent-border);
  border-radius: 12px;
  padding: 11px;
  margin-bottom: 18px;
  transition: background 0.3s, border-color 0.3s;
}

.plan-label {
  color: var(--text-muted);
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  margin-bottom: 8px;
}

.plan-content {
  display: flex;
  align-items: center;
  gap: 9px;
}

.plan-icon-small {
  width: 34px;
  height: 34px;
  border-radius: 9px;
  background: var(--bg-secondary);
  color: var(--accent);
  display: flex;
  align-items: center;
  justify-content: center;
}

.plan-icon-small svg {
  width: 18px;
  height: 18px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.plan-content > div:last-child {
  display: flex;
  flex-direction: column;
}

.plan-content strong {
  font-size: 13px;
  color: var(--text-primary);
}

.plan-content span {
  font-size: 10px;
  color: var(--accent);
  margin-top: 2px;
}

/* =====================================================
   MENU
===================================================== */
.menu {
  display: flex;
  flex-direction: column;
  gap: 5px;
  overflow-y: auto;
}

.menu-item {
  width: 100%;
  border: none;
  background: transparent;
  padding: 11px 14px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 12px;
  text-align: left;
  cursor: pointer;
  font-size: 14px;
  color: var(--text-secondary);
  transition: 0.2s;
}

.menu-item svg {
  width: 19px;
  height: 19px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
  flex-shrink: 0;
}

.menu-item:hover {
  background: var(--bg-hover);
  color: var(--accent);
}

.menu-item.active {
  background: linear-gradient(90deg, var(--accent-light), var(--accent));
  color: white;
  box-shadow: 0 6px 16px rgba(124, 58, 237, 0.18);
}

/* =====================================================
   LOGOUT
===================================================== */
.sidebar-bottom {
  margin-top: auto;
}

.logout-btn {
  width: 100%;
  border: none;
  background: transparent;
  color: var(--text-secondary);
  padding: 12px 14px;
  border-radius: 10px;
  display: flex;
  gap: 12px;
  align-items: center;
  cursor: pointer;
  font-size: 14px;
  transition: 0.2s;
}

.logout-btn svg {
  width: 19px;
  height: 19px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.logout-btn:hover {
  background: #fef2f2;
  color: #dc2626;
}

[data-theme="dark"] .logout-btn:hover {
  background: rgba(220, 38, 38, 0.15);
}

/* =====================================================
   MAIN
===================================================== */
.main-content {
  flex: 1;
  padding: 30px 35px;
  min-width: 0;
  background: var(--bg-primary);
  transition: background 0.3s;
}

/* =====================================================
   ✅ BANNIÈRE EXPIRATION
===================================================== */
.banner {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 16px 20px;
  border-radius: 12px;
  margin-bottom: 20px;
  border-left: 4px solid;
  transition: 0.2s;
}

.banner-warning {
  background: var(--warning-bg, #fef3c7);
  border-color: #f59e0b;
  color: #92400e;
}

.banner-danger {
  background: var(--danger-bg, #fee2e2);
  border-color: #dc2626;
  color: #991b1b;
}

.banner-icon {
  width: 42px;
  height: 42px;
  min-width: 42px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.5);
  flex-shrink: 0;
}

.banner-icon svg {
  width: 22px;
  height: 22px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.banner-text {
  flex: 1;
}

.banner-text strong {
  display: block;
  font-size: 14px;
  margin-bottom: 4px;
}

.banner-text p {
  margin: 0;
  font-size: 12px;
  opacity: 0.85;
}

.banner-btn {
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  background: #dc2626;
  color: white;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  font-family: inherit;
  white-space: nowrap;
}

.banner-btn:hover:not(:disabled) {
  background: #b91c1c;
  transform: translateY(-1px);
  box-shadow: 0 6px 16px rgba(220, 38, 38, 0.25);
}

.banner-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.banner-warning .banner-btn {
  background: #f59e0b;
}

.banner-warning .banner-btn:hover:not(:disabled) {
  background: #d97706;
  box-shadow: 0 6px 16px rgba(245, 158, 11, 0.25);
}

/* =====================================================
   HEADER
===================================================== */
.top-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.page-label {
  display: inline-block;
  padding: 5px 10px;
  margin-bottom: 9px;
  background: var(--accent-bg);
  border: 1px solid var(--accent-border);
  border-radius: 20px;
  color: var(--accent);
  font-size: 11px;
  font-weight: 600;
  transition: background 0.3s, border-color 0.3s, color 0.3s;
}

.top-header h1 {
  margin: 0;
  font-size: 28px;
  color: var(--text-primary);
  letter-spacing: -0.5px;
}

.top-header p {
  margin: 7px 0 0;
  color: var(--text-secondary);
  font-size: 14px;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 20px;
}

/* =====================================================
   NOTIFICATION
===================================================== */
.notification {
  width: 42px;
  height: 42px;
  background: var(--bg-secondary);
  border: 1px solid var(--border-color);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: var(--text-secondary);
  transition: background 0.3s, border-color 0.3s;
}

.notification svg {
  width: 19px;
  height: 19px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

/* =====================================================
   DARK MODE TOGGLE
===================================================== */
.dark-toggle {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  border: 1px solid var(--border-color);
  background: var(--bg-secondary);
  color: var(--text-secondary);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.2s;
}

.dark-toggle:hover {
  background: var(--bg-hover);
  color: var(--accent);
}

.dark-toggle svg {
  width: 20px;
  height: 20px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

/* =====================================================
   PROFILE
===================================================== */
.profile {
  display: flex;
  align-items: center;
  gap: 10px;
}

.profile > div:last-child {
  display: flex;
  flex-direction: column;
}

.profile strong {
  font-size: 13px;
  color: var(--text-primary);
}

.profile span {
  font-size: 11px;
  color: var(--text-secondary);
  margin-top: 3px;
}

/* =====================================================
   STATS
===================================================== */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
  margin-bottom: 25px;
}

.stat-card {
  background: var(--bg-secondary);
  border: 1px solid var(--border-color);
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 8px 25px rgba(23, 32, 51, 0.04);
  transition: background 0.3s, border-color 0.3s;
}

.stat-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.stat-title {
  color: var(--text-secondary);
  font-size: 13px;
}

.stat-card h2 {
  margin: 8px 0 0;
  font-size: 25px;
  color: var(--text-primary);
}

.stat-icon {
  width: 42px;
  height: 42px;
  background: var(--accent-bg);
  color: var(--accent);
  border: 1px solid var(--accent-border);
  border-radius: 11px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.3s, border-color 0.3s;
}

.stat-icon svg {
  width: 21px;
  height: 21px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.stat-icon.warning {
  background: var(--warning-bg);
  border-color: var(--warning-text);
  color: var(--warning-text);
}

.stat-description {
  color: var(--text-muted);
  font-size: 12px;
  margin: 15px 0 0;
}

/* =====================================================
   WELCOME
===================================================== */
.welcome-card {
  background: var(--bg-secondary);
  border: 1px solid var(--border-color);
  border-radius: 18px;
  padding: 55px 30px;
  text-align: center;
  margin-bottom: 25px;
  transition: background 0.3s, border-color 0.3s;
}

.welcome-icon {
  width: 70px;
  height: 70px;
  background: var(--accent-bg);
  border: 1px solid var(--accent-border);
  border-radius: 50%;
  margin: 0 auto 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--accent);
}

.welcome-icon svg {
  width: 31px;
  height: 31px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
}

.welcome-card h2 {
  margin: 0 0 10px;
  font-size: 23px;
  color: var(--text-primary);
}

.welcome-card p {
  max-width: 600px;
  margin: auto;
  color: var(--text-secondary);
  line-height: 1.6;
  font-size: 14px;
}

.welcome-actions {
  display: flex;
  justify-content: center;
  gap: 12px;
  margin-top: 25px;
}

.primary-btn,
.secondary-btn {
  border-radius: 9px;
  padding: 11px 18px;
  cursor: pointer;
  font-size: 13px;
  transition: 0.2s;
}

.primary-btn {
  border: none;
  background: linear-gradient(90deg, var(--accent-light), var(--accent));
  color: white;
  box-shadow: 0 7px 18px rgba(124, 58, 237, 0.18);
}

.secondary-btn {
  background: var(--bg-secondary);
  color: var(--accent);
  border: 1px solid var(--accent-border);
}

/* =====================================================
   DASHBOARD GRID
===================================================== */
.dashboard-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 20px;
}

.dashboard-card {
  background: var(--bg-secondary);
  border: 1px solid var(--border-color);
  border-radius: 15px;
  padding: 22px;
  box-shadow: 0 8px 25px rgba(23, 32, 51, 0.04);
  transition: background 0.3s, border-color 0.3s;
}

.large-card {
  min-width: 0;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.card-header h3 {
  margin: 0;
  font-size: 16px;
  color: var(--text-primary);
}

.card-header p {
  margin: 5px 0 0;
  color: var(--text-muted);
  font-size: 12px;
}

.card-header select {
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 7px 10px;
  background: var(--bg-secondary);
  color: var(--text-primary);
  outline: none;
}

/* =====================================================
   TABLE
===================================================== */
.table-container {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 13px 10px;
  text-align: left;
  border-bottom: 1px solid var(--border-light);
  font-size: 13px;
  color: var(--text-primary);
}

th {
  color: var(--text-muted);
  font-size: 11px;
  font-weight: 500;
}

.status {
  padding: 5px 9px;
  border-radius: 20px;
  font-size: 11px;
}

.status.paid {
  background: var(--success-bg);
  color: var(--success-text);
}

.status.pending {
  background: var(--warning-bg);
  color: var(--warning-text);
}

.status.late {
  background: var(--danger-bg);
  color: var(--danger-text);
}

.link-btn {
  background: transparent;
  border: none;
  cursor: pointer;
  color: var(--accent);
  font-size: 12px;
  font-weight: 600;
}

/* =====================================================
   EMPTY
===================================================== */
.empty-section {
  text-align: center;
  padding: 35px 15px;
}

.empty-icon {
  width: 48px;
  height: 48px;
  margin: 0 auto 10px;
  border-radius: 13px;
  background: var(--accent-bg);
  color: var(--accent);
  display: flex;
  align-items: center;
  justify-content: center;
}

.empty-icon svg {
  width: 23px;
  height: 23px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
}

.empty-icon.success {
  background: var(--success-bg);
  color: var(--success-text);
}

.empty-section h4 {
  margin: 0 0 7px;
  font-size: 14px;
  color: var(--text-primary);
}

.empty-section p {
  margin: 0;
  color: var(--text-muted);
  font-size: 12px;
}

/* =====================================================
   PLACEHOLDER
===================================================== */
.page-placeholder {
  background: var(--bg-secondary);
  border: 1px solid var(--border-color);
  border-radius: 15px;
  min-height: 400px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  transition: background 0.3s, border-color 0.3s;
}

.placeholder-icon {
  width: 65px;
  height: 65px;
  margin-bottom: 15px;
  border-radius: 16px;
  background: var(--accent-bg);
  border: 1px solid var(--accent-border);
  color: var(--accent);
  display: flex;
  align-items: center;
  justify-content: center;
}

.placeholder-icon svg {
  width: 31px;
  height: 31px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
}

/* =====================================================
   NOTIFICATIONS BADGE
===================================================== */
.notif-badge {
  margin-left: auto;
  min-width: 22px;
  height: 22px;
  padding: 0 7px;
  border-radius: 11px;
  background: #dc2626;
  color: white;
  font-size: 11px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(220, 38, 38, 0.30);
}

.menu-item.active .notif-badge {
  background: rgba(255, 255, 255, 0.30);
  box-shadow: none;
}

/* =====================================================
   RESPONSIVE
===================================================== */
@media (max-width: 1100px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .dashboard-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 800px) {
  .sidebar {
    width: 220px;
  }

  .main-content {
    padding: 20px;
  }

  .top-header {
    align-items: flex-start;
    gap: 20px;
  }

  .header-right {
    display: none;
  }
}

@media (max-width: 600px) {
  .sidebar {
    display: none;
  }

  .main-content {
    padding: 15px;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }

  .top-header h1 {
    font-size: 22px;
  }

  .welcome-actions {
    flex-direction: column;
  }

  .primary-btn,
  .secondary-btn {
    width: 100%;
  }

  /* ✅ Bannière responsive */
  .banner {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }

  .banner-btn {
    width: 100%;
    text-align: center;
  }
}

</style>