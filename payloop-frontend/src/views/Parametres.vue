<template>
  <div class="settings-page">

    <!-- HEADER -->
    <div class="page-header">
      <div>
        <div class="page-label">Paramètres</div>
        <h1>Paramètres</h1>
        <p>Gérez les informations de votre entreprise et de votre compte.</p>
      </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button :class="{ active: tab === 'company' }" @click="tab = 'company'">
        <svg viewBox="0 0 24 24">
          <path d="M3 21h18" />
          <path d="M5 21V7l8-4v18" />
          <path d="M19 21V11l-6-4" />
          <path d="M9 9v.01" />
          <path d="M9 12v.01" />
          <path d="M9 15v.01" />
          <path d="M9 18v.01" />
        </svg>
        <span>Entreprise</span>
      </button>
      <button :class="{ active: tab === 'security' }" @click="tab = 'security'">
        <svg viewBox="0 0 24 24">
          <rect x="3" y="11" width="18" height="11" rx="2" />
          <path d="M7 11V7a5 5 0 0 1 10 0v4" />
        </svg>
        <span>Sécurité</span>
      </button>
      <button :class="{ active: tab === 'plan' }" @click="tab = 'plan'">
        <svg viewBox="0 0 24 24">
          <path d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
          <path d="M9 12l2 2 4-4" />
        </svg>
        <span>Offre</span>
      </button>
      <button :class="{ active: tab === 'appearance' }" @click="tab = 'appearance'">
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="4" />
          <path d="M12 2v2" />
          <path d="M12 20v2" />
          <path d="M4.93 4.93l1.41 1.41" />
          <path d="M17.66 17.66l1.41 1.41" />
          <path d="M2 12h2" />
          <path d="M20 12h2" />
          <path d="M4.93 19.07l1.41-1.41" />
          <path d="M17.66 6.34l1.41-1.41" />
        </svg>
        <span>Apparence</span>
      </button>
      <button :class="{ active: tab === 'danger' }" @click="tab = 'danger'">
        <svg viewBox="0 0 24 24">
          <path d="M3 6h18" />
          <path d="M8 6V4h8v2" />
          <path d="M19 6l-1 15H6L5 6" />
          <path d="M10 11v6" />
          <path d="M14 11v6" />
        </svg>
        <span>Danger</span>
      </button>
    </div>

    <!-- ═══════════════════════════════════════════
         TAB : ENTREPRISE
    ═══════════════════════════════════════════ -->
    <div v-if="tab === 'company'" class="settings-card">

      <div class="card-header">
        <div class="card-icon">
          <svg viewBox="0 0 24 24">
            <path d="M3 21h18" />
            <path d="M5 21V7l8-4v18" />
            <path d="M19 21V11l-6-4" />
            <path d="M9 9v.01" />
            <path d="M9 12v.01" />
            <path d="M9 15v.01" />
            <path d="M9 18v.01" />
          </svg>
        </div>
        <div class="card-header-text">
          <h2>Informations de l'entreprise</h2>
          <p>Ces informations apparaîtront sur vos factures.</p>
        </div>
      </div>

      <form @submit.prevent="saveCompany">
        <div class="form-grid">
          <div class="form-group">
            <label>Nom de l'entreprise *</label>
            <input v-model="company.name" type="text" required />
          </div>

          <div class="form-group">
            <label>Email *</label>
            <input v-model="company.email" type="email" required />
          </div>

          <div class="form-group">
            <label>Téléphone</label>
            <input v-model="company.phone" type="tel" placeholder="Ex : 0612345678" />
          </div>

          <div class="form-group">
            <label>Ville</label>
            <input v-model="company.city" type="text" placeholder="Ex : Laâyoune" />
          </div>

          <div class="form-group full">
            <label>Adresse</label>
            <input v-model="company.address" type="text" placeholder="Ex : 12 Rue Mohammed V" />
          </div>

          <div class="form-group">
            <label>ICE</label>
            <input v-model="company.ice" type="text" placeholder="Ex : 001234567000012" />
          </div>
        </div>

        <button type="submit" class="primary-btn" :disabled="saving">
          <svg viewBox="0 0 24 24">
            <path d="M5 12l4 4L19 6" />
          </svg>
          {{ saving ? 'Enregistrement…' : 'Enregistrer' }}
        </button>
      </form>
    </div>

    <!-- ═══════════════════════════════════════════
         TAB : SÉCURITÉ
    ═══════════════════════════════════════════ -->
    <div v-if="tab === 'security'" class="settings-card">

      <div class="card-header">
        <div class="card-icon">
          <svg viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
          </svg>
        </div>
        <div class="card-header-text">
          <h2>Sécurité</h2>
          <p>Changez votre mot de passe régulièrement.</p>
        </div>
      </div>

      <form @submit.prevent="changePassword">
        <div class="form-grid">
          <div class="form-group full">
            <label>Mot de passe actuel *</label>
            <input v-model="password.current" type="password" required />
          </div>

          <div class="form-group full">
            <label>Nouveau mot de passe *</label>
            <input v-model="password.new" type="password" required minlength="8" />
            <small>Minimum 8 caractères</small>
          </div>

          <div class="form-group full">
            <label>Confirmer le nouveau mot de passe *</label>
            <input v-model="password.confirm" type="password" required minlength="8" />
          </div>
        </div>

        <p v-if="passwordError" class="error-msg">{{ passwordError }}</p>

        <button type="submit" class="primary-btn" :disabled="saving">
          <svg viewBox="0 0 24 24">
            <path d="M5 12l4 4L19 6" />
          </svg>
          {{ saving ? 'Enregistrement…' : 'Changer le mot de passe' }}
        </button>
      </form>
    </div>

    <!-- ═══════════════════════════════════════════
         TAB : OFFRE
    ═══════════════════════════════════════════ -->
    <div v-if="tab === 'plan'" class="settings-card">

      <div class="card-header">
        <div class="card-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
            <path d="M9 12l2 2 4-4" />
          </svg>
        </div>
        <div class="card-header-text">
          <h2>Votre offre</h2>
          <p>Changez votre offre à tout moment.</p>
        </div>
      </div>

      <!-- PLAN ACTUEL -->
      <div class="current-plan-display">
        <div>
          <div class="plan-current-label">Offre actuelle</div>
          <div class="plan-name-display">{{ planName }}</div>
        </div>
        <div class="plan-price-display">
          {{ planPrice }} DH <span>/ mois</span>
        </div>
      </div>

      <!-- ⏳ DOWNGRADE PROGRAMMÉ -->
      <div v-if="pendingPlan" class="pending-plan-notice">
        <span class="pending-icon">⏳</span>
        <div class="pending-plan-text">
          <strong>Changement programmé</strong>
          <p>
            Votre offre passera à <strong>{{ pendingPlan.name }}</strong>
            le <strong>{{ pendingPlanDate }}</strong>.
            Vous conservez <strong>{{ planName }}</strong> jusqu'à cette date.
          </p>
        </div>
      </div>

      <h3 class="sub-title">Changer d'offre</h3>

      <div class="plans-grid">
        <!-- STARTER -->
        <div
          class="plan-option"
          :class="{ selected: selectedPlanId === 2 }"
          @click="selectedPlanId = 2"
        >
          <div class="plan-option-header">
            <strong>Starter</strong>
            <span v-if="planId === 2" class="current-badge">Actuel</span>
          </div>
          <div class="plan-option-price">199 DH <span>/ mois</span></div>
          <ul class="plan-option-features">
            <li>✓ Gestion clients</li>
            <li>✓ Abonnements</li>
            <li>✓ Paiements</li>
            <li>✓ Factures</li>
          </ul>
        </div>

        <!-- BUSINESS -->
        <div
          class="plan-option popular"
          :class="{ selected: selectedPlanId === 3 }"
          @click="selectedPlanId = 3"
        >
          <div class="plan-option-header">
            <strong>Business</strong>
            <span v-if="planId === 3" class="current-badge">Actuel</span>
          </div>
          <div class="plan-option-price">399 DH <span>/ mois</span></div>
          <ul class="plan-option-features">
            <li>✓ Tout Starter</li>
            <li>✓ Multi-utilisateurs</li>
            <li>✓ Gestion avancée</li>
            <li>✓ Support dédié</li>
          </ul>
        </div>
      </div>

      <button
        v-if="selectedPlanId && selectedPlanId !== planId"
        class="primary-btn"
        :disabled="saving"
        @click="changePlan"
      >
        <svg viewBox="0 0 24 24">
          <path d="M5 12l4 4L19 6" />
        </svg>
        {{ saving ? 'Traitement…' : (selectedPlanId === 3 ? 'Passer à Business' : 'Passer à Starter') }}
      </button>
    </div>

    <!-- ═══════════════════════════════════════════
         TAB : APPARENCE
    ═══════════════════════════════════════════ -->
    <div v-if="tab === 'appearance'" class="settings-card">

      <div class="card-header">
        <div class="card-icon">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2" />
            <path d="M12 20v2" />
            <path d="M4.93 4.93l1.41 1.41" />
            <path d="M17.66 17.66l1.41 1.41" />
            <path d="M2 12h2" />
            <path d="M20 12h2" />
            <path d="M4.93 19.07l1.41-1.41" />
            <path d="M17.66 6.34l1.41-1.41" />
          </svg>
        </div>
        <div class="card-header-text">
          <h2>Apparence</h2>
          <p>Personnalisez l'apparence de l'application.</p>
        </div>
      </div>

      <div class="theme-grid">
        <!-- LIGHT -->
        <div
          class="theme-option"
          :class="{ selected: theme === 'light' }"
          @click="setTheme('light')"
        >
          <div class="theme-preview light-preview">
            <div class="preview-bar"></div>
            <div class="preview-content"></div>
          </div>
          <div class="theme-label">☀️ Clair</div>
        </div>

        <!-- DARK -->
        <div
          class="theme-option"
          :class="{ selected: theme === 'dark' }"
          @click="setTheme('dark')"
        >
          <div class="theme-preview dark-preview">
            <div class="preview-bar"></div>
            <div class="preview-content"></div>
          </div>
          <div class="theme-label">🌙 Sombre</div>
        </div>

        
      </div>

      <p class="theme-hint">
        Thème actuel : <strong>{{ themeLabel }}</strong>
      </p>
    </div>

    
    
    <div v-if="tab === 'danger'" class="settings-card danger-card">

      <div class="card-header">
        <div class="card-icon danger-icon">
          <svg viewBox="0 0 24 24">
            <path d="M3 6h18" />
            <path d="M8 6V4h8v2" />
            <path d="M19 6l-1 15H6L5 6" />
            <path d="M10 11v6" />
            <path d="M14 11v6" />
          </svg>
        </div>
        <div class="card-header-text">
          <h2>Danger zone</h2>
          <p>Ces actions sont irréversibles.</p>
        </div>
      </div>

      <div class="danger-block">
        <div class="danger-info">
          <h3>Supprimer le compte</h3>
          <p>
            Toutes vos données (clients, abonnements, factures, paiements)
            seront définitivement supprimées. Cette action est irréversible.
          </p>
        </div>

        <button class="danger-btn" @click="showDeleteModal = true">
          <svg viewBox="0 0 24 24">
            <path d="M3 6h18" />
            <path d="M8 6V4h8v2" />
            <path d="M19 6l-1 15H6L5 6" />
          </svg>
          Supprimer mon compte
        </button>
      </div>
    </div>

    <!-- MODAL : SUPPRIMER COMPTE -->
    <div v-if="showDeleteModal" class="modal-overlay" @click.self="closeDeleteModal">
      <div class="modal">
        <div class="modal-icon">⚠️</div>
        <h3>Supprimer votre compte ?</h3>
        <p class="modal-desc">
          Cette action est <strong>permanente</strong>.
          Toutes vos données seront perdues.
        </p>

        <div class="form-group">
          <label>Pour confirmer, tapez <strong>SUPPRIMER</strong></label>
          <input v-model="deleteConfirmation" type="text" placeholder="SUPPRIMER" />
        </div>

        <div class="form-group">
          <label>Votre mot de passe</label>
          <input v-model="deletePassword" type="password" placeholder="••••••••" />
        </div>

        <div class="modal-actions">
          <button class="secondary-btn" @click="closeDeleteModal">Annuler</button>
          <button
            class="danger-btn"
            :disabled="saving || deleteConfirmation !== 'SUPPRIMER'"
            @click="confirmDelete"
          >
            {{ saving ? 'Suppression…' : 'Supprimer' }}
          </button>
        </div>
      </div>
    </div>

  </div>
</template>


<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/axios'

const router = useRouter()

/* ===================== STATE ===================== */
const tab    = ref('company')
const saving = ref(false)

const company = ref({ name: '', email: '', phone: '', address: '', city: '', ice: '' })
const password = ref({ current: '', new: '', confirm: '' })
const passwordError = ref('')

const planId = ref(2)
const planName = ref('Starter')
const planPrice = ref(199)
const selectedPlanId = ref(2)

/* ✅ Pending downgrade */
const pendingPlan = ref(null)
const pendingPlanDate = ref('')

const theme = ref('light')

const showDeleteModal = ref(false)
const deleteConfirmation = ref('')
const deletePassword = ref('')

const themeLabel = computed(() =>
  ({ light: 'Clair', dark: 'Sombre', auto: 'Auto' }[theme.value] || 'Clair')
)

/* ===================== CHARGER ===================== */
async function loadCompany() {
  try {
    const { data } = await api.get('/settings/company')
    company.value = {
      name: data.name || '', email: data.email || '',
      phone: data.phone || '', address: data.address || '',
      city: data.city || '', ice: data.ice || '',
    }
  } catch (e) { console.error(e) }
}

function loadPlanFromStorage() {
  const user = JSON.parse(localStorage.getItem('user') || '{}')

  planId.value         = Number(user.plan?.id || 2)
  planName.value       = user.plan?.name || 'Starter'
  planPrice.value      = Number(user.plan?.price || 199)
  selectedPlanId.value = planId.value

  // ✅ Pending downgrade plan
  if (user.pending_plan && user.pending_plan_effective_at) {
    pendingPlan.value = {
      id:   user.pending_plan.id,
      name: user.pending_plan.name,
    }

    pendingPlanDate.value = new Date(user.pending_plan_effective_at)
      .toLocaleDateString('fr-FR', {
        day:   'numeric',
        month: 'long',
        year:  'numeric',
      })
  } else {
    pendingPlan.value = null
    pendingPlanDate.value = ''
  }
}

function loadTheme() {
  theme.value = localStorage.getItem('theme') || 'light'
}

/* ===================== ENTREPRISE ===================== */
async function saveCompany() {
  saving.value = true
  try {
    await api.put('/settings/company', company.value)
    alert('✅ Entreprise mise à jour')
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur')
  } finally { saving.value = false }
}

/* ===================== SÉCURITÉ ===================== */
async function changePassword() {
  passwordError.value = ''
  if (password.value.new !== password.value.confirm) {
    passwordError.value = 'Les mots de passe ne correspondent pas'
    return
  }
  if (password.value.new.length < 8) {
    passwordError.value = 'Minimum 8 caractères'
    return
  }

  saving.value = true
  try {
    await api.post('/settings/password', {
      current_password: password.value.current,
      password: password.value.new,
      password_confirmation: password.value.confirm,
    })
    alert('✅ Mot de passe changé')
    password.value = { current: '', new: '', confirm: '' }
  } catch (e) {
    passwordError.value = e.response?.data?.message || 'Erreur'
  } finally { saving.value = false }
}

/* ===================== OFFRE ===================== */
async function changePlan() {
  if (!selectedPlanId.value) return

  const newPlanName = selectedPlanId.value === 3 ? 'Business' : 'Starter'
  const newPrice    = selectedPlanId.value === 3 ? 399 : 199

  /* ============================================
     ✅ DOWNGRADE → pas de paiement, programmé
  ============================================ */
  if (selectedPlanId.value < planId.value) {
    if (!confirm(
      `Rétrograder à ${newPlanName} (${newPrice} DH/mois) ?\n\n` +
      `Le changement sera appliqué à la fin de votre période payée.\n` +
      `Aucun paiement n'est requis maintenant.`
    )) {
      return
    }

    saving.value = true

    try {
      const { data } = await api.post('/settings/plan/downgrade', {
        plan_id: selectedPlanId.value,
      })

      // ✅ Mettre à jour le localStorage
      const user = JSON.parse(localStorage.getItem('user') || '{}')
      user.pending_plan = {
        id:   selectedPlanId.value,
        name: newPlanName,
      }
      user.pending_plan_effective_at = data.effective_at
      localStorage.setItem('user', JSON.stringify(user))

      // ✅ Rafraîchir le state local
      loadPlanFromStorage()

      alert(
        `✅ Votre offre passera à ${newPlanName} le ${data.effective_at}.\n` +
        `Vous conservez ${planName.value} jusqu'à cette date.`
      )
      router.push('/dashboard')

    } catch (e) {
      console.error(e)
      alert(e.response?.data?.message || 'Erreur lors du changement d\'offre.')
    } finally {
      saving.value = false
    }

    return
  }

  /* ============================================
     ✅ UPGRADE → paiement immédiat
  ============================================ */
  if (!confirm(
    `Passer à ${newPlanName} (${newPrice} DH/mois) ?\n` +
    `Vous allez être redirigé vers la page de paiement.`
  )) {
    return
  }

  saving.value = true

  try {
    const { data } = await api.post('/settings/plan', {
      plan_id: selectedPlanId.value,
    })

    if (data.invoice_id) {
      router.push({
        path: '/payment',
        query: {
          plan:       data.plan_name || newPlanName,
          price:      data.amount    || newPrice,
          invoice_id: data.invoice_id,
          from:       'settings',
        }
      })
    } else {
      alert('Erreur : aucune facture créée.')
    }

  } catch (e) {
    console.error(e)
    alert(e.response?.data?.message || 'Erreur lors du changement d\'offre.')
  } finally {
    saving.value = false
  }
}

/* ===================== APPARENCE ===================== */
function setTheme(newTheme) {
  theme.value = newTheme
  localStorage.setItem('theme', newTheme)
  document.documentElement.setAttribute('data-theme', newTheme)

  if (newTheme === 'dark') document.body.classList.add('dark-mode')
  else document.body.classList.remove('dark-mode')
}

/* ===================== DANGER ===================== */
function closeDeleteModal() {
  showDeleteModal.value = false
  deleteConfirmation.value = ''
  deletePassword.value = ''
}

async function confirmDelete() {
  if (deleteConfirmation.value !== 'SUPPRIMER') return

  saving.value = true
  try {
    await api.delete('/settings/account', {
      data: { confirmation: deleteConfirmation.value, password: deletePassword.value }
    })
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    alert('✅ Compte supprimé')
    router.push('/login')
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur')
  } finally { saving.value = false }
}

/* ===================== INIT ===================== */
onMounted(() => {
  loadCompany()
  loadPlanFromStorage()
  loadTheme()
  if (theme.value === 'dark') document.body.classList.add('dark-mode')
})
</script>


<style scoped>
* { box-sizing: border-box; }

.settings-page { color: var(--text-primary, #172033); }

/* ================= HEADER ================= */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 25px;
}

.page-label {
  display: inline-block;
  padding: 5px 10px;
  margin-bottom: 9px;
  background: var(--accent-bg, #f5f0ff);
  border: 1px solid var(--accent-border, #e9ddff);
  border-radius: 20px;
  color: var(--accent, #7c3aed);
  font-size: 11px;
  font-weight: 600;
}

.page-header h1 { margin: 0; font-size: 28px; letter-spacing: -0.5px; color: var(--text-primary, #172033); }
.page-header p { margin: 7px 0 0; color: var(--text-secondary, #6b7280); font-size: 14px; }

/* ================= TABS ================= */
.tabs {
  display: flex;
  gap: 8px;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--border-color, #e9e7ef);
  overflow-x: auto;
}

.tabs button {
  padding: 12px 18px;
  border: none;
  background: transparent;
  color: var(--text-secondary, #6b7280);
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  transition: 0.2s;
  font-family: inherit;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 8px;
}

.tabs button svg {
  width: 16px;
  height: 16px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.tabs button:hover { color: var(--accent, #7c3aed); }

.tabs button.active {
  color: var(--accent, #7c3aed);
  border-bottom-color: var(--accent, #7c3aed);
}

/* ================= CARD ================= */
.settings-card {
  background: var(--bg-secondary, white);
  border: 1px solid var(--border-color, #e9e7ef);
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(23, 32, 51, 0.04);
  padding: 25px;
  transition: background 0.3s, border-color 0.3s;
}

/* ================= CARD HEADER ================= */
.card-header {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 25px;
}

.card-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: var(--accent-bg, #f5f0ff);
  border: 1px solid var(--accent-border, #e9ddff);
  color: var(--accent, #7c3aed);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: background 0.3s, border-color 0.3s;
}

.card-icon svg {
  width: 24px;
  height: 24px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.card-icon.danger-icon {
  background: var(--danger-bg, #fef2f2);
  border-color: var(--danger-bg, #fecaca);
  color: var(--danger-text, #dc2626);
}

.card-header-text h2 {
  margin: 0;
  font-size: 17px;
  color: var(--text-primary, #172033);
}

.card-header-text p {
  margin: 5px 0 0;
  color: var(--text-muted, #9ca3af);
  font-size: 12px;
}

/* ================= FORM ================= */
.form-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px;
  margin-bottom: 25px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 7px;
}

.form-group.full { grid-column: 1 / -1; }

.form-group label {
  font-size: 12px;
  font-weight: 600;
  color: var(--text-secondary, #374151);
}

.form-group input {
  width: 100%;
  height: 43px;
  padding: 0 12px;
  border: 1px solid var(--border-color, #e5e7eb);
  border-radius: 9px;
  outline: none;
  color: var(--text-primary, #172033);
  background: var(--bg-secondary, white);
  font-size: 13px;
  font-family: inherit;
  transition: 0.2s;
}

.form-group input::placeholder { color: var(--text-muted, #b0b5bf); }

.form-group input:focus {
  border-color: var(--accent, #a78bfa);
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08);
}

.form-group small {
  color: var(--text-muted, #9ca3af);
  font-size: 11px;
}

/* ================= BUTTONS ================= */
.primary-btn,
.secondary-btn,
.danger-btn {
  min-height: 42px;
  padding: 10px 17px;
  border-radius: 9px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  font-family: inherit;
}

.primary-btn {
  border: none;
  color: white;
  background: linear-gradient(90deg, var(--accent-light, #9147ff), var(--accent, #7c3aed));
  box-shadow: 0 7px 18px rgba(124, 58, 237, 0.18);
}

.primary-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(124, 58, 237, 0.28);
}

.primary-btn:disabled { opacity: 0.6; cursor: not-allowed; }

.primary-btn svg,
.danger-btn svg {
  width: 17px;
  height: 17px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.9;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.secondary-btn {
  border: 1px solid var(--accent-border, #ddd6fe);
  background: var(--bg-secondary, white);
  color: var(--accent, #7c3aed);
}

.secondary-btn:hover { background: var(--bg-hover, #f5f0ff); }

.danger-btn {
  border: none;
  color: white;
  background: #dc2626;
  box-shadow: 0 7px 18px rgba(220, 38, 38, 0.18);
}

.danger-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(220, 38, 38, 0.28);
}

.danger-btn:disabled { opacity: 0.5; cursor: not-allowed; }

/* ================= ERROR ================= */
.error-msg {
  color: var(--danger-text, #dc2626);
  background: var(--danger-bg, #fef2f2);
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  margin: 10px 0;
  border: 1px solid var(--danger-bg, #fecaca);
}

/* ================= PLAN DISPLAY ================= */
.current-plan-display {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 22px 25px;
  background: linear-gradient(135deg, var(--accent-light, #9147ff), var(--accent, #7c3aed));
  border-radius: 14px;
  color: white;
  margin-bottom: 25px;
  box-shadow: 0 12px 30px rgba(124, 58, 237, 0.18);
}

.plan-current-label {
  display: block;
  font-size: 11px;
  opacity: 0.8;
  text-transform: uppercase;
  letter-spacing: 0.7px;
  margin-bottom: 5px;
}

.plan-name-display { font-size: 24px; font-weight: 800; }
.plan-price-display { font-size: 22px; font-weight: 700; }
.plan-price-display span { font-size: 12px; opacity: 0.8; }

.sub-title {
  font-size: 14px;
  color: var(--text-secondary, #374151);
  margin: 0 0 15px;
  font-weight: 600;
}

/* ================= PENDING PLAN NOTICE ================= */
.pending-plan-notice {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 16px 20px;
  margin-bottom: 25px;
  background: #fef3c7;
  border: 1px solid #fde68a;
  border-radius: 12px;
}

.pending-icon {
  font-size: 26px;
  line-height: 1;
  flex-shrink: 0;
}

.pending-plan-text strong {
  display: block;
  color: #92400e;
  font-size: 14px;
  margin-bottom: 4px;
}

.pending-plan-text p {
  margin: 0;
  color: #78350f;
  font-size: 12px;
  line-height: 1.5;
}

.pending-plan-text p strong {
  display: inline;
  color: #78350f;
  font-size: 12px;
  margin: 0;
}

/* ================= PLANS GRID ================= */
.plans-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  margin-bottom: 25px;
}

.plan-option {
  padding: 20px;
  border: 2px solid var(--border-color, #e5e7eb);
  border-radius: 14px;
  background: var(--bg-secondary, white);
  cursor: pointer;
  transition: 0.2s;
  position: relative;
}

.plan-option:hover {
  border-color: var(--accent-border, #ddd6fe);
  transform: translateY(-2px);
}

.plan-option.selected {
  border-color: var(--accent, #7c3aed);
  background: var(--bg-tertiary, #faf9ff);
  box-shadow: 0 8px 25px rgba(124, 58, 237, 0.12);
}

.plan-option.popular::before {
  content: '⭐ Plus populaire';
  position: absolute;
  top: -10px;
  right: 15px;
  background: linear-gradient(90deg, var(--accent-light, #9147ff), var(--accent, #7c3aed));
  color: white;
  padding: 4px 12px;
  border-radius: 12px;
  font-size: 10px;
  font-weight: 700;
}

.plan-option-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.plan-option-header strong { font-size: 16px; color: var(--text-primary, #172033); }

.current-badge {
  background: var(--success-bg, #dcfce7);
  color: var(--success-text, #15803d);
  padding: 3px 9px;
  border-radius: 10px;
  font-size: 10px;
  font-weight: 700;
}

.plan-option-price {
  font-size: 22px;
  font-weight: 800;
  color: var(--accent, #7c3aed);
  margin-bottom: 15px;
}

.plan-option-price span { font-size: 12px; font-weight: 500; color: var(--text-muted, #9ca3af); }

.plan-option-features {
  list-style: none;
  padding: 0;
  margin: 0;
}

.plan-option-features li {
  font-size: 12px;
  color: var(--text-secondary, #4b5563);
  padding: 3px 0;
}

/* ================= THEME ================= */
.theme-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 25px;
}

.theme-option {
  padding: 15px;
  border: 2px solid var(--border-color, #e5e7eb);
  border-radius: 12px;
  cursor: pointer;
  transition: 0.2s;
  text-align: center;
}

.theme-option:hover {
  border-color: var(--accent-border, #ddd6fe);
  transform: translateY(-2px);
}

.theme-option.selected {
  border-color: var(--accent, #7c3aed);
  background: var(--bg-tertiary, #faf9ff);
  box-shadow: 0 8px 25px rgba(124, 58, 237, 0.12);
}

.theme-preview {
  height: 80px;
  border-radius: 8px;
  margin-bottom: 10px;
  overflow: hidden;
  position: relative;
  border: 1px solid var(--border-color, #e5e7eb);
}

.light-preview { background: white; }
.light-preview .preview-bar { height: 15px; background: #f5f0ff; }
.light-preview .preview-content { height: 65px; background: #faf9ff; }

.dark-preview { background: #1e293b; }
.dark-preview .preview-bar { height: 15px; background: #0f172a; }
.dark-preview .preview-content { height: 65px; background: #334155; }

.auto-preview { background: linear-gradient(135deg, white 50%, #1e293b 50%); }
.auto-preview .preview-bar { height: 15px; background: linear-gradient(90deg, #f5f0ff 50%, #0f172a 50%); }
.auto-preview .preview-content { height: 65px; background: linear-gradient(90deg, #faf9ff 50%, #334155 50%); }

.theme-label {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-primary, #172033);
}

.theme-hint {
  text-align: center;
  color: var(--text-secondary, #6b7280);
  font-size: 13px;
}

/* ================= DANGER ================= */
.danger-card {
  border: 1px solid var(--danger-bg, #fecaca);
}

.danger-block {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  padding: 20px;
  background: var(--danger-bg, #fef2f2);
  border: 1px solid var(--danger-bg, #fecaca);
  border-radius: 12px;
}

.danger-info h3 {
  margin: 0 0 8px;
  font-size: 15px;
  color: var(--danger-text, #991b1b);
}

.danger-info p {
  margin: 0;
  font-size: 12px;
  color: var(--danger-text, #b91c1c);
  line-height: 1.5;
  max-width: 400px;
}

/* ================= MODAL ================= */
.modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15, 23, 42, 0.65);
  backdrop-filter: blur(5px);
}

.modal {
  width: 450px;
  max-width: calc(100% - 40px);
  background: var(--bg-secondary, white);
  border-radius: 18px;
  padding: 35px;
  text-align: center;
  box-shadow: 0 25px 80px rgba(0, 0, 0, 0.30);
}

.modal-icon { font-size: 50px; margin-bottom: 15px; }

.modal h3 {
  margin: 0 0 10px;
  font-size: 20px;
  color: var(--danger-text, #991b1b);
}

.modal-desc {
  margin: 0 0 25px;
  color: var(--text-secondary, #6b7280);
  font-size: 13px;
  line-height: 1.6;
}

.modal .form-group {
  margin-bottom: 15px;
  text-align: left;
}

.modal-actions {
  display: flex;
  gap: 10px;
  margin-top: 25px;
}

.modal-actions button { flex: 1; }

/* ================= RESPONSIVE ================= */
@media (max-width: 700px) {
  .settings-card { padding: 20px; }
  .form-grid { grid-template-columns: 1fr; }
  .form-group.full { grid-column: auto; }
  .plans-grid { grid-template-columns: 1fr; }
  .theme-grid { grid-template-columns: 1fr; }
  .danger-block { flex-direction: column; align-items: flex-start; }
  .current-plan-display { flex-direction: column; align-items: flex-start; gap: 10px; }
}
</style>