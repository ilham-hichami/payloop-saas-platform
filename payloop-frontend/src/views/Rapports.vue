<template>
  <div class="reports-page">

    <!-- HEADER -->
    <div class="page-header">
      <div>
        <div class="page-label">Exports</div>
        <h1>Rapports & Exports</h1>
        <p>Téléchargez vos données en PDF ou CSV.</p>
      </div>
    </div>

    <!-- LOADING -->
    <div v-if="loading" class="loading">Chargement…</div>

    <!-- EXPORTS — 4 cards -->
    <div v-else class="exports-section">

      

      <div class="exports-grid">

        <!-- CLIENTS -->
        <div class="export-card">
          <div class="export-icon">
            <svg viewBox="0 0 24 24">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
          </div>
          <div class="export-content">
            <h3>Clients</h3>
            <p>{{ counts.clients }} client(s)</p>
          </div>
          <div class="export-actions">
            <button class="btn-pdf" @click="downloadExport('clients', 'pdf')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M9 15h6" />
                <path d="M9 18h6" />
              </svg>
              PDF
            </button>
            <button class="btn-csv" @click="downloadExport('clients', 'csv')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h2" />
                <path d="M14 13h2" />
                <path d="M8 17h2" />
                <path d="M14 17h2" />
              </svg>
              CSV
            </button>
          </div>
        </div>

        <!-- ABONNEMENTS -->
        <div class="export-card">
          <div class="export-icon">
            <svg viewBox="0 0 24 24">
              <path d="M3 12a9 9 0 0 1 15.5-6.2" />
              <path d="M21 12a9 9 0 0 1-15.5 6.2" />
              <path d="M18 3v4h-4" />
              <path d="M6 21v-4h4" />
            </svg>
          </div>
          <div class="export-content">
            <h3>Abonnements</h3>
            <p>{{ counts.subscriptions }} abonnement(s)</p>
          </div>
          <div class="export-actions">
            <button class="btn-pdf" @click="downloadExport('subscriptions', 'pdf')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M9 15h6" />
                <path d="M9 18h6" />
              </svg>
              PDF
            </button>
            <button class="btn-csv" @click="downloadExport('subscriptions', 'csv')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h2" />
                <path d="M14 13h2" />
                <path d="M8 17h2" />
                <path d="M14 17h2" />
              </svg>
              CSV
            </button>
          </div>
        </div>

        <!-- FACTURES -->
        <div class="export-card">
          <div class="export-icon">
            <svg viewBox="0 0 24 24">
              <path d="M6 2h9l5 5v15H6z" />
              <path d="M14 2v6h6" />
              <path d="M9 13h6" />
              <path d="M9 17h6" />
            </svg>
          </div>
          <div class="export-content">
            <h3>Factures</h3>
            <p>{{ counts.invoices }} facture(s)</p>
          </div>
          <div class="export-actions">
            <button class="btn-pdf" @click="downloadExport('invoices', 'pdf')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M9 15h6" />
                <path d="M9 18h6" />
              </svg>
              PDF
            </button>
            <button class="btn-csv" @click="downloadExport('invoices', 'csv')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h2" />
                <path d="M14 13h2" />
                <path d="M8 17h2" />
                <path d="M14 17h2" />
              </svg>
              CSV
            </button>
          </div>
        </div>

        <!-- PAIEMENTS -->
        <div class="export-card">
          <div class="export-icon">
            <svg viewBox="0 0 24 24">
              <rect x="2" y="5" width="20" height="14" rx="2" />
              <path d="M2 10h20" />
              <path d="M6 15h4" />
            </svg>
          </div>
          <div class="export-content">
            <h3>Paiements</h3>
            <p>{{ counts.payments }} paiement(s)</p>
          </div>
          <div class="export-actions">
            <button class="btn-pdf" @click="downloadExport('payments', 'pdf')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M9 15h6" />
                <path d="M9 18h6" />
              </svg>
              PDF
            </button>
            <button class="btn-csv" @click="downloadExport('payments', 'csv')">
              <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h2" />
                <path d="M14 13h2" />
                <path d="M8 17h2" />
                <path d="M14 17h2" />
              </svg>
              CSV
            </button>
          </div>
        </div>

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
const loading = ref(false)

const counts = ref({
  clients:       0,
  subscriptions: 0,
  invoices:      0,
  payments:      0,
})


/* =====================================================
   CHARGER LES COUNTS
===================================================== */
async function fetchCounts() {
  loading.value = true
  try {
    const [clientsRes, subsRes, invoicesRes, paymentsRes] = await Promise.all([
      api.get('/clients'),
      api.get('/client-subscriptions'),
      api.get('/client-invoices'),
      api.get('/payments'),
    ])

    counts.value = {
      clients:       Array.isArray(clientsRes.data) ? clientsRes.data.length : (clientsRes.data.data?.length ?? 0),
      subscriptions: Array.isArray(subsRes.data)    ? subsRes.data.length    : (subsRes.data.data?.length ?? 0),
      invoices:      Array.isArray(invoicesRes.data) ? invoicesRes.data.length : (invoicesRes.data.data?.length ?? 0),
      payments:      Array.isArray(paymentsRes.data) ? paymentsRes.data.length : (paymentsRes.data.data?.length ?? 0),
    }

    console.log('📊 Counts:', counts.value)

  } catch (e) {
    console.error('❌ Erreur counts:', e)
  } finally {
    loading.value = false
  }
}


/* =====================================================
   DOWNLOAD EXPORT
===================================================== */
async function downloadExport(type, format) {
  try {
    const token = localStorage.getItem('token')

    const url = `http://192.168.0.107:8000/api/reports/export/${type}?format=${format}`

    console.log(`📥 Downloading: ${url}`)

    const response = await fetch(url, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': format === 'pdf' ? 'application/pdf' : 'text/csv',
      },
    })

    if (!response.ok) {
      throw new Error(`Erreur ${response.status}`)
    }

    const blob = await response.blob()

    const ext = format === 'pdf' ? 'pdf' : 'csv'
    const date = new Date().toISOString().split('T')[0]
    const filename = `${type}-${date}.${ext}`

    const downloadUrl = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = downloadUrl
    link.download = filename
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(downloadUrl)

    console.log(`✅ ${filename} téléchargé`)

  } catch (e) {
    console.error('❌ Erreur export:', e)
    alert('Erreur lors du téléchargement')
  }
}


/* =====================================================
   INIT
===================================================== */
onMounted(fetchCounts)
</script>


<style scoped>
* { box-sizing: border-box; }

.reports-page { color: var(--text-primary, #172033); }

/* ================= HEADER ================= */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 25px;
  flex-wrap: wrap;
  gap: 15px;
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

.loading {
  text-align: center;
  padding: 80px;
  color: var(--text-secondary, #6b7280);
}

/* ================= EXPORTS ================= */
.exports-section {
  margin-bottom: 25px;
}

.section-heading {
  margin: 0 0 20px;
  font-size: 18px;
  color: var(--text-primary, #172033);
  font-weight: 700;
}

.exports-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
}

.export-card {
  background: var(--bg-secondary, white);
  border: 1px solid var(--border-color, #e9e7ef);
  border-radius: 15px;
  padding: 22px;
  box-shadow: 0 8px 25px rgba(23, 32, 51, 0.04);
  display: flex;
  flex-direction: column;
  gap: 15px;
  transition: background 0.3s, border-color 0.3s, transform 0.2s, box-shadow 0.2s;
}

.export-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(124, 58, 237, 0.10);
  border-color: var(--accent-border, #e9ddff);
}

/* ================= EXPORT ICON (bhal Dashboard stat-icon) ================= */
.export-icon {
  width: 52px;
  height: 52px;
  border-radius: 14px;
  background: var(--accent-bg, #f5f0ff);
  border: 1px solid var(--accent-border, #e9ddff);
  color: var(--accent, #7c3aed);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.3s, border-color 0.3s;
}

.export-icon svg {
  width: 24px;
  height: 24px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.export-content h3 {
  margin: 0;
  font-size: 16px;
  color: var(--text-primary, #172033);
  font-weight: 700;
}

.export-content p {
  margin: 5px 0 0;
  font-size: 13px;
  color: var(--text-muted, #9ca3af);
}

.export-actions {
  display: flex;
  gap: 8px;
  margin-top: auto;
  padding-top: 10px;
  border-top: 1px solid var(--border-light, #f5f3f8);
}

/* ================= BUTTONS PDF / CSV ================= */
.btn-pdf,
.btn-csv {
  flex: 1;
  padding: 10px 12px;
  border: none;
  border-radius: 9px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  font-family: inherit;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}

.btn-pdf svg,
.btn-csv svg {
  width: 14px;
  height: 14px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.9;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.btn-pdf {
  background: var(--danger-bg, #fef2f2);
  color: var(--danger-text, #dc2626);
  border: 1px solid var(--danger-bg, #fecaca);
}

.btn-pdf:hover {
  background: #fee2e2;
  transform: translateY(-1px);
  box-shadow: 0 5px 12px rgba(220, 38, 38, 0.15);
}

.btn-csv {
  background: var(--success-bg, #dcfce7);
  color: var(--success-text, #15803d);
  border: 1px solid var(--success-bg, #86efac);
}

.btn-csv:hover {
  background: #bbf7d0;
  transform: translateY(-1px);
  box-shadow: 0 5px 12px rgba(21, 128, 61, 0.15);
}

/* ================= RESPONSIVE ================= */
@media (max-width: 1100px) {
  .exports-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 600px) {
  .exports-grid { grid-template-columns: 1fr; }
  .page-header {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>