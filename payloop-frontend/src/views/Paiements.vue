<template>
  <div class="payments-page">

    <!-- ================= HEADER ================= -->
    <div class="page-header">
      <div>
        <div class="page-label">Gestion des paiements</div>
        <h1>Paiements clients</h1>
        <p>Suivez les paiements reçus de vos clients.</p>
      </div>
    </div>


    <!-- ================= LISTE ================= -->
    <div class="payments-card">

      <div class="card-header">
        <div>
          <h2>Historique des paiements</h2>
          <p>{{ payments.length }} paiement(s)</p>
        </div>
      </div>

      <!-- CHARGEMENT -->
      <div v-if="loading" class="empty-state">
        <p>Chargement…</p>
      </div>

      <!-- VIDE -->
      <div v-else-if="payments.length === 0" class="empty-state">
        <div class="empty-icon">💰</div>
        <h3>Aucun paiement</h3>
        <p>Les paiements apparaîtront ici après que les clients aient payé leurs factures.</p>
      </div>

      <!-- TABLE -->
      <div v-else class="table-container">
        <table>
          <thead>
            <tr>
              <th>Client</th>
              <th>Facture</th>
              <th>Montant</th>
              <th>Méthode</th>
              <th>Statut</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in payments" :key="p.id">

              <!-- CLIENT (via invoice) -->
              <td>
                <div class="client-cell">
                  <div class="client-avatar">
                    {{ p.invoice?.client?.first_name?.charAt(0) || '?' }}
                  </div>
                  <div>
                    <strong>
                      {{ p.invoice?.client?.first_name || '—' }}
                      {{ p.invoice?.client?.last_name || '' }}
                    </strong>
                    <span>{{ p.invoice?.client?.email || '—' }}</span>
                  </div>
                </div>
              </td>

              <!-- FACTURE -->
              <td>
                <span v-if="p.invoice" class="invoice-ref">
                  {{ p.invoice.invoice_number }}
                </span>
                <span v-else class="muted">—</span>
              </td>

              <!-- MONTANT -->
              <td>
                <strong class="amount">{{ formatMoney(p.amount) }}</strong>
              </td>

              <!-- MÉTHODE -->
              <td>
                <span class="method" :class="p.method">
                  {{ methodLabel(p.method) }}
                </span>
              </td>

              <!-- STATUT -->
              <td>
                <span class="status" :class="p.status">
                  {{ statusLabel(p.status) }}
                </span>
              </td>

              <!-- DATE (created_at) -->
              <td>{{ formatDate(p.created_at) }}</td>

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
const payments = ref([])
const loading  = ref(false)


/* =====================================================
   CHARGEMENT
===================================================== */
async function fetchPayments() {
  loading.value = true
  try {
    const { data } = await api.get('/payments')
    payments.value = Array.isArray(data) ? data : (data.data ?? [])
    console.log('💰 Paiements:', payments.value)
  } catch (e) {
    console.error('Erreur chargement paiements:', e)
  } finally {
    loading.value = false
  }
}


/* =====================================================
   HELPERS
===================================================== */
function methodLabel(m) {
  return {
    cash:     '💵 Espèces',
    card:     '💳 Carte',
    transfer: '🏦 Virement',
    paypal:   '🅿️ PayPal',
    other:    '❓ Autre',
  }[m] || m || '—'
}

function statusLabel(s) {
  return {
    success:   'Réussi',
    pending:   'En attente',
    failed:    'Échoué',
    cancelled: 'Annulé',
  }[s] || s || '—'
}

function formatDate(d) {
  if (!d) return '—'
  return new Date(d).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function formatMoney(a) {
  return new Intl.NumberFormat('fr-MA', {
    maximumFractionDigits: 0
  }).format(Number(a || 0)) + ' DH'
}


/* =====================================================
   INIT
===================================================== */
onMounted(fetchPayments)
</script>


<style scoped>
* { box-sizing: border-box; }

.payments-page { color: #172033; }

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

/* ================= CARD ================= */
.payments-card {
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

/* INVOICE REF */
.invoice-ref {
  color: #7c3aed;
  font-size: 12px;
  font-weight: 600;
}

.muted { color: #9ca3af; }

/* AMOUNT */
.amount {
  color: #172033;
  font-size: 13px;
}

/* MÉTHODE */
.method {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  background: #f1f5f9;
  color: #475569;
}

.method.cash     { background: #dcfce7; color: #15803d; }
.method.card     { background: #dbeafe; color: #1d4ed8; }
.method.transfer { background: #fef3c7; color: #b45309; }
.method.paypal   { background: #e0e7ff; color: #3730a3; }

/* STATUT */
.status {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.status.success   { background: #dcfce7; color: #15803d; }
.status.pending   { background: #fef3c7; color: #b45309; }
.status.failed    { background: #fee2e2; color: #b91c1c; }
.status.cancelled { background: #f1f5f9; color: #64748b; }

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