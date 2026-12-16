<template>
  <div class="invoices-page">

    <!-- ================= HEADER ================= -->
    <div class="page-header">
      <div>
        <div class="page-label">Gestion des factures</div>
        <h1>Factures clients</h1>
        <p>Gérez les factures de vos clients.</p>
      </div>
    </div>


    <!-- ================= LISTE ================= -->
    <div class="invoices-card">

      <div class="card-header">
        <div>
          <h2>Liste des factures</h2>
          <p>{{ invoices.length }} facture(s)</p>
        </div>
      </div>

      <div v-if="loading" class="empty-state">
        <p>Chargement…</p>
      </div>

      <div v-else-if="invoices.length === 0" class="empty-state">
        <div class="empty-icon">🧾</div>
        <h3>Aucune facture</h3>
        <p>Les factures apparaîtront automatiquement après création d'un abonnement.</p>
      </div>

      <div v-else class="table-container">
        <table>
          <thead>
            <tr>
              <th>N° Facture</th>
              <th>Client</th>
              <th>Montant</th>
              <th>Émission</th>
              <th>Échéance</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="inv in invoices" :key="inv.id">

              <!-- N° -->
              <td>
                <strong class="invoice-num">{{ inv.invoice_number }}</strong>
              </td>

              <!-- CLIENT -->
              <td>
                <div class="client-cell">
                  <div class="client-avatar">
                    {{ inv.client?.first_name?.charAt(0) || '?' }}
                  </div>
                  <div>
                    <strong>
                      {{ inv.client?.first_name }} {{ inv.client?.last_name }}
                    </strong>
                    <span>{{ inv.client?.email || '—' }}</span>
                  </div>
                </div>
              </td>

              <!-- MONTANT -->
              <td>
                <strong>{{ formatMoney(inv.total || inv.amount) }}</strong>
              </td>

              <!-- ÉMISSION -->
              <td>{{ formatDate(inv.issue_date) }}</td>

              <!-- ÉCHÉANCE -->
              <td>{{ formatDate(inv.due_date) }}</td>

              <!-- STATUT -->
              <td>
                <span class="status" :class="inv.status">
                  {{ statusLabel(inv.status) }}
                </span>
              </td>

              <!-- ACTIONS -->
              <td>
                <div class="actions">
                  <button
                    v-if="inv.status !== 'paid'"
                    class="action-btn success"
                    title="Marquer payée"
                    @click="markAsPaid(inv)"
                  >
                    ✅
                  </button>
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
const invoices = ref([])
const loading  = ref(false)


/* =====================================================
   CHARGEMENT
===================================================== */
async function fetchInvoices() {
  loading.value = true
  try {
    const { data } = await api.get('/client-invoices')
    invoices.value = Array.isArray(data) ? data : (data.data ?? [])
  } catch (e) {
    console.error('Erreur chargement factures:', e)
    alert(e.response?.data?.message || 'Erreur de chargement.')
  } finally {
    loading.value = false
  }
}


/* =====================================================
   MARQUER PAYÉE
===================================================== */
async function markAsPaid(inv) {
  if (!confirm(`Marquer la facture ${inv.invoice_number} comme payée ?`)) return
  try {
    const { data } = await api.post(`/client-invoices/${inv.id}/pay`)
    const idx = invoices.value.findIndex(i => i.id === inv.id)
    if (idx !== -1) invoices.value[idx] = data.invoice ?? data.data
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur.')
  }
}


/* =====================================================
   HELPERS
===================================================== */
function statusLabel(s) {
  return {
    pending:   'En attente',
    paid:      'Payée',
    late:      'En retard',
    cancelled: 'Annulée',
  }[s] || s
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
onMounted(fetchInvoices)
</script>


<style scoped>
* { box-sizing: border-box; }

.invoices-page { color: #172033; }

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

.page-header h1 { margin: 0; font-size: 28px; letter-spacing: -0.5px; }
.page-header p { margin: 7px 0 0; color: #6b7280; font-size: 14px; }

/* ================= CARD ================= */
.invoices-card {
  background: white;
  border: 1px solid #e9e7ef;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(23,32,51,.04);
  padding: 22px;
}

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

.invoice-num {
  color: #7c3aed;
  font-size: 12px;
  letter-spacing: .3px;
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

/* STATUS */
.status {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.status.pending   { background: #fef3c7; color: #b45309; }
.status.paid      { background: #dcfce7; color: #15803d; }
.status.late      { background: #fee2e2; color: #b91c1c; }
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
  transition: .2s;
}

.action-btn.success { color: #16a34a; }
.action-btn.success:hover {
  background: #dcfce7;
  border-color: #86efac;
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
.empty-state p { margin: 0; color: #9ca3af; font-size: 13px; }
</style>