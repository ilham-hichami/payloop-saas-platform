<template>
  <div class="subs-page">

    <!-- ================= HEADER ================= -->
    <div class="page-header">
      <div>
        <div class="page-label">Gestion des abonnements</div>
        <h1>Abonnements clients</h1>
        <p>Gérez les abonnements de vos clients.</p>
      </div>

      <button
        v-if="!showForm"
        class="primary-btn"
        @click="openCreateForm"
      >
        <svg viewBox="0 0 24 24">
          <path d="M12 5v14" />
          <path d="M5 12h14" />
        </svg>
        Créer un abonnement
      </button>
    </div>


    <!-- ================= FORMULAIRE ================= -->
    <div v-if="showForm" class="form-card">

      <div class="form-header">
        <div>
          <h2>{{ editingId ? 'Modifier' : 'Créer' }} un abonnement</h2>
          <p>Renseignez les informations de l'abonnement.</p>
        </div>

        <button class="close-btn" @click="closeForm">×</button>
      </div>

      <form @submit.prevent="saveSubscription">

        <div class="form-grid">

          <!-- CLIENT -->
          <div class="form-group">
            <label>Client <span>*</span></label>
            <select v-model="form.client_id" required>
              <option value="">— Choisir un client —</option>
              <option v-for="c in clients" :key="c.id" :value="c.id">
                {{ c.first_name }} {{ c.last_name }}
              </option>
            </select>
          </div>

          <!-- NOM -->
          <div class="form-group">
            <label>Type d'abonnement <span>*</span></label>
            <input
              v-model="form.name"
              type="text"
              placeholder="Ex : Salle de sport, Coaching VIP..."
              required
            />
          </div>

          <!-- MONTANT -->
          <div class="form-group">
            <label>Montant (DH) <span>*</span></label>
            <input
              v-model.number="form.amount"
              type="number"
              step="0.01"
              min="0"
              placeholder="Ex : 300"
              required
            />
          </div>

          <!-- CYCLE -->
          <div class="form-group">
            <label>Cycle de facturation</label>
            <select v-model="form.billing_cycle">
              <option value="monthly">Mensuel</option>
              <option value="quarterly">Trimestriel</option>
              <option value="yearly">Annuel</option>
            </select>
          </div>

          <!-- DATE DÉBUT -->
          <div class="form-group">
            <label>Date début <span>*</span></label>
            <input v-model="form.start_date" type="date" required />
          </div>

          <!-- DATE FIN -->
          <div class="form-group">
            <label>Date fin <span>*</span></label>
            <input v-model="form.end_date" type="date" required />
          </div>

          <!-- STATUT -->
          <div class="form-group">
            <label>Statut</label>
            <select v-model="form.status">
              <option value="active">Actif</option>
              <option value="pending">En attente</option>
              <option value="expired">Expiré</option>
              <option value="cancelled">Annulé</option>
            </select>
          </div>

          <!-- DESCRIPTION -->
          <div class="form-group full">
            <label>Description</label>
            <input
              v-model="form.description"
              type="text"
              placeholder="Détails (optionnel)"
            />
          </div>

        </div>

        <div class="form-actions">
          <button type="button" class="secondary-btn" @click="closeForm">
            Annuler
          </button>

          <button type="submit" class="primary-btn" :disabled="saving">
            {{ saving ? 'Enregistrement…' : 'Enregistrer' }}
          </button>
        </div>

      </form>
    </div>


    <!-- ================= LISTE ================= -->
    <div v-else class="subs-card">

      <div class="card-header">
        <div>
          <h2>Liste des abonnements</h2>
          <p>{{ subscriptions.length }} abonnement(s)</p>
        </div>
      </div>

      <!-- CHARGEMENT -->
      <div v-if="loading" class="empty-state">
        <p>Chargement…</p>
      </div>

      <!-- VIDE -->
      <div v-else-if="subscriptions.length === 0" class="empty-state">
        <div class="empty-icon">📋</div>
        <h3>Aucun abonnement</h3>
        <p>Commencez par créer votre premier abonnement.</p>
        <button class="primary-btn" @click="openCreateForm">
          Créer mon premier abonnement
        </button>
      </div>

      <!-- TABLE -->
      <div v-else class="table-container">
        <table>
          <thead>
            <tr>
              <th>Client</th>
              <th>Type</th>
              <th>Période</th>
              <th>Montant</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="sub in subscriptions" :key="sub.id">

              <!-- CLIENT -->
              <td>
                <div class="client-cell">
                  <div class="client-avatar">
                    {{ sub.client?.first_name?.charAt(0) || '?' }}
                  </div>
                  <div>
                    <strong>
                      {{ sub.client?.first_name }} {{ sub.client?.last_name }}
                    </strong>
                    <span>{{ sub.client?.email || '—' }}</span>
                  </div>
                </div>
              </td>

              <!-- TYPE -->
              <td>
                <strong>{{ sub.name }}</strong>
                <div class="cycle">{{ cycleLabel(sub.billing_cycle) }}</div>
              </td>

              <!-- PÉRIODE -->
              <td>
                {{ formatDate(sub.start_date) }}
                <span class="arrow">→</span>
                {{ formatDate(sub.end_date) }}
              </td>

              <!-- MONTANT -->
              <td>
                <strong>{{ formatMoney(sub.amount) }}</strong>
              </td>

              <!-- STATUT -->
              <td>
                <span class="status" :class="sub.status">
                  {{ statusLabel(sub.status) }}
                </span>
              </td>

              <!-- ACTIONS -->
              <td>
                <div class="actions">
                  <button class="action-btn" title="Modifier" @click="editSubscription(sub)">✏️</button>
                  <button class="action-btn delete" title="Supprimer" @click="deleteSubscription(sub.id)">🗑️</button>
                </div>
              </td>

            </tr>
          </tbody>
        </table>
      </div>

    </div>

  </div>
</template>


<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api/axios'

/* =====================================================
   STATE
===================================================== */
const subscriptions = ref([])
const clients       = ref([])
const loading       = ref(false)
const saving        = ref(false)
const showForm      = ref(false)
const editingId     = ref(null)

const emptyForm = () => ({
  client_id:     '',
  name:          '',
  description:   '',
  amount:        0,
  billing_cycle: 'monthly',
  start_date:    '',
  end_date:      '',
  status:        'active',
})

const form = ref(emptyForm())


/* =====================================================
   CHARGEMENT
===================================================== */
async function fetchSubscriptions() {
  loading.value = true
  try {
    const { data } = await api.get('/client-subscriptions')
    subscriptions.value = Array.isArray(data) ? data : (data.data ?? [])
  } catch (e) {
    console.error('Erreur chargement abonnements:', e)
    alert(e.response?.data?.message || 'Erreur de chargement.')
  } finally {
    loading.value = false
  }
}

async function fetchClients() {
  try {
    const { data } = await api.get('/clients')
    clients.value = Array.isArray(data) ? data : (data.data ?? [])
  } catch (e) {
    console.error('Erreur chargement clients:', e)
  }
}


/* =====================================================
   FORMULAIRE
===================================================== */
function openCreateForm() {
  editingId.value = null
  form.value = emptyForm()
  showForm.value = true
}

function closeForm() {
  showForm.value = false
  editingId.value = null
  form.value = emptyForm()
}

function editSubscription(sub) {
  editingId.value = sub.id
  form.value = {
    client_id:     sub.client_id,
    name:          sub.name,
    description:   sub.description || '',
    amount:        Number(sub.amount),
    billing_cycle: sub.billing_cycle,
    start_date:    sub.start_date?.substring(0, 10),
    end_date:      sub.end_date?.substring(0, 10),
    status:        sub.status,
  }
  showForm.value = true
}


/* =====================================================
   CRÉER / MODIFIER
===================================================== */
async function saveSubscription() {
  saving.value = true
  try {
    if (editingId.value) {
      // Modification — ma-kayn-ch fatura jdida
      await api.put(`/client-subscriptions/${editingId.value}`, form.value)
      await fetchSubscriptions()
      closeForm()
    } else {
      // Création — facture auto mn backend
      const { data } = await api.post('/client-subscriptions', form.value)

      console.log('Abonnement + Facture:', data)

      // ✅ Message confirmation
      if (data.invoice) {
        alert(
          `✅ Abonnement créé !\n\n` +
          `📋 N° Facture : ${data.invoice.invoice_number}\n` +
          `💰 Total : ${data.invoice.total} DH\n` +
          `📅 Échéance : ${data.invoice.due_date}`
        )
      } else {
        alert('Abonnement créé avec succès.')
      }

      await fetchSubscriptions()
      closeForm()
    }
  } catch (e) {
    console.error('Erreur save:', e)

    if (e.response?.status === 422) {
      const errs = e.response.data.errors || {}
      const msg = Object.entries(errs)
        .map(([f, m]) => `• ${f}: ${m.join(', ')}`)
        .join('\n')
      alert('Erreurs de validation :\n\n' + msg)
    } else {
      alert(e.response?.data?.message || 'Erreur.')
    }
  } finally {
    saving.value = false
  }
}

/* =====================================================
   SUPPRIMER
===================================================== */
async function deleteSubscription(id) {
  if (!confirm('Supprimer cet abonnement ?')) return
  try {
    await api.delete(`/client-subscriptions/${id}`)
    subscriptions.value = subscriptions.value.filter(s => s.id !== id)
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur suppression.')
  }
}


/* =====================================================
   HELPERS
===================================================== */
function statusLabel(s) {
  return {
    active:    'Actif',
    pending:   'En attente',
    expired:   'Expiré',
    cancelled: 'Annulé',
  }[s] || s
}

function cycleLabel(c) {
  return {
    monthly:   'Mensuel',
    quarterly: 'Trimestriel',
    yearly:    'Annuel',
  }[c] || c
}

function formatDate(d) {
  if (!d) return '—'
  return new Date(d).toLocaleDateString('fr-FR')
}

function formatMoney(a) {
  return new Intl.NumberFormat('fr-MA', {
    maximumFractionDigits: 0
  }).format(Number(a || 0)) + ' DH'
}


/* =====================================================
   INIT
===================================================== */
onMounted(async () => {
  await Promise.all([fetchSubscriptions(), fetchClients()])
})
</script>


<style scoped>
* { box-sizing: border-box; }

.subs-page { color: #172033; }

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
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  border-radius: 20px;
  color: #7c3aed;
  font-size: 11px;
  font-weight: 600;
}

.page-header h1 {
  margin: 0;
  font-size: 28px;
  letter-spacing: -0.5px;
}

.page-header p {
  margin: 7px 0 0;
  color: #6b7280;
  font-size: 14px;
}

/* ================= BUTTONS ================= */
.primary-btn,
.secondary-btn {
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
  transition: .2s;
}

.primary-btn {
  border: none;
  color: white;
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  box-shadow: 0 7px 18px rgba(124,58,237,.18);
}

.primary-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px rgba(124,58,237,.28);
}

.primary-btn:disabled { opacity: .6; cursor: not-allowed; }

.primary-btn svg {
  width: 17px; height: 17px;
  fill: none; stroke: currentColor;
  stroke-width: 1.9;
  stroke-linecap: round; stroke-linejoin: round;
}

.secondary-btn {
  border: 1px solid #ddd6fe;
  background: white;
  color: #7c3aed;
}

.secondary-btn:hover { background: #f5f0ff; }

/* ================= CARDS ================= */
.form-card,
.subs-card {
  background: white;
  border: 1px solid #e9e7ef;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(23,32,51,.04);
}

/* ================= FORM HEADER ================= */
.form-header {
  padding: 23px 25px;
  border-bottom: 1px solid #f0eef4;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.form-header h2 { margin: 0; font-size: 18px; }
.form-header p { margin: 6px 0 0; color: #9ca3af; font-size: 12px; }

.close-btn {
  width: 38px; height: 38px;
  border-radius: 9px;
  border: 1px solid #e5e7eb;
  background: white;
  color: #6b7280;
  cursor: pointer;
  font-size: 22px;
  line-height: 1;
}

.close-btn:hover {
  background: #fef2f2;
  color: #dc2626;
}

/* ================= FORM ================= */
.form-card form { padding: 25px; }

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px;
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
  color: #374151;
}

.form-group label span { color: #dc2626; }

.form-group input,
.form-group select {
  width: 100%;
  height: 43px;
  padding: 0 12px;
  border: 1px solid #e5e7eb;
  border-radius: 9px;
  outline: none;
  color: #172033;
  background: white;
  font-size: 13px;
  transition: .2s;
}

.form-group input:focus,
.form-group select:focus {
  border-color: #a78bfa;
  box-shadow: 0 0 0 3px rgba(124,58,237,.08);
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding-top: 20px;
  margin-top: 20px;
  border-top: 1px solid #f0eef4;
}

/* ================= LISTE ================= */
.subs-card { padding: 22px; }

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.card-header h2 { margin: 0; font-size: 17px; }
.card-header p { margin: 5px 0 0; color: #9ca3af; font-size: 12px; }

/* ================= TABLE ================= */
.table-container { overflow-x: auto; }

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 13px 10px;
  text-align: left;
  border-bottom: 1px solid #f0f0f0;
  font-size: 13px;
}

th {
  color: #9ca3af;
  font-size: 11px;
  font-weight: 600;
}

/* CLIENT CELL */
.client-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.client-avatar {
  width: 36px; height: 36px;
  min-width: 36px;
  border-radius: 50%;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  color: #7c3aed;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 700;
}

.client-cell > div:last-child {
  display: flex;
  flex-direction: column;
}

.client-cell strong { font-size: 12px; }
.client-cell span {
  margin-top: 3px;
  color: #9ca3af;
  font-size: 10px;
}

/* CYCLE */
.cycle {
  margin-top: 3px;
  font-size: 10px;
  color: #9ca3af;
}

/* ARROW */
.arrow { color: #9ca3af; margin: 0 4px; }

/* STATUS */
.status {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.status.active    { background: #dcfce7; color: #15803d; }
.status.pending   { background: #fef3c7; color: #b45309; }
.status.expired   { background: #fee2e2; color: #b91c1c; }
.status.cancelled { background: #f1f5f9; color: #64748b; }

/* ACTIONS */
.actions { display: flex; gap: 6px; }

.action-btn {
  width: 34px; height: 34px;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  background: white;
  cursor: pointer;
  font-size: 14px;
}

.action-btn:hover { background: #f5f0ff; }

.action-btn.delete:hover {
  background: #fef2f2;
  border-color: #fecaca;
}

/* EMPTY */
.empty-state {
  text-align: center;
  padding: 65px 20px;
}

.empty-icon {
  font-size: 42px;
  margin-bottom: 15px;
}

.empty-state h3 { margin: 0 0 7px; font-size: 16px; }
.empty-state p { margin: 0 0 20px; color: #9ca3af; font-size: 13px; }

/* ================= RESPONSIVE ================= */
@media (max-width: 700px) {
  .page-header {
    align-items: flex-start;
    flex-direction: column;
    gap: 18px;
  }

  .form-grid { grid-template-columns: 1fr; }
  .form-group.full { grid-column: auto; }
  .form-actions { flex-direction: column-reverse; }
  .form-actions button { width: 100%; }
}
</style>