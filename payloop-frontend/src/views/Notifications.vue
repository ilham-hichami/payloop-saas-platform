<template>
  <div class="notifications-page">

    <!-- HEADER -->
    <div class="page-header">
      <div>
        <div class="page-label">Notifications</div>
        <h1>Notifications</h1>
        <p>{{ unreadCount }} non lue(s) sur {{ notifications.length }}</p>
      </div>

      <button v-if="unreadCount > 0" class="mark-all-btn" @click="markAllAsRead">
  <svg viewBox="0 0 24 24" class="btn-icon">
    <path d="M5 12l4 4L19 6" />
  </svg>
  Tout marquer comme lu
</button>
    </div>

    <!-- FILTRES -->
    <div class="filters">
      <button
        :class="{ active: filter === 'all' }"
        @click="filter = 'all'"
      >
        Toutes ({{ notifications.length }})
      </button>
      <button
        :class="{ active: filter === 'unread' }"
        @click="filter = 'unread'"
      >
        Non lues ({{ unreadCount }})
      </button>
    </div>

    <!-- CHARGEMENT -->
    <div v-if="loading" class="loading">Chargement…</div>

    <!-- VIDE -->
    <div v-else-if="filteredNotifications.length === 0" class="empty-state">
  <div class="empty-icon">
    <svg viewBox="0 0 24 24">
      <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
      <path d="M13.7 21a2 2 0 0 1-3.4 0" />
    </svg>
  </div>
  <h3>Aucune notification</h3>
  <p>Vous êtes à jour !</p>
</div>

    <!-- LISTE -->
    <div v-else class="notif-list">
      <div
        v-for="n in filteredNotifications"
        :key="n.id"
        class="notif-item"
        :class="{ unread: !n.is_read }"
        @click="markAsRead(n)"
      >
        <div class="notif-icon" :class="n.color">
  <svg v-if="n.type === 'payment_success' || n.type === 'subscription_renewed'" viewBox="0 0 24 24">
    <path d="M5 12l4 4L19 6" />
  </svg>

  <svg v-else-if="n.type === 'subscription_expiring'" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="9" />
    <path d="M12 7v5l3 3" />
  </svg>

  <svg v-else-if="n.type === 'subscription_expired' || n.type === 'payment_failed'" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="9" />
    <path d="M15 9l-6 6" />
    <path d="M9 9l6 6" />
  </svg>

  <svg v-else-if="n.type === 'invoice_ready'" viewBox="0 0 24 24">
    <path d="M6 2h9l5 5v15H6z" />
    <path d="M14 2v6h6" />
    <path d="M9 13h6" />
    <path d="M9 17h6" />
  </svg>

  <svg v-else-if="n.type === 'new_client'" viewBox="0 0 24 24">
    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
    <circle cx="9" cy="7" r="4" />
    <path d="M19 8v6" />
    <path d="M22 11h-6" />
  </svg>

  <svg v-else viewBox="0 0 24 24">
    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
    <path d="M13.7 21a2 2 0 0 1-3.4 0" />
  </svg>
</div>

        <div class="notif-content">
          <div class="notif-header">
            <strong>{{ n.title }}</strong>
            <span v-if="!n.is_read" class="unread-dot"></span>
          </div>
          <p>{{ n.message }}</p>
          <span class="notif-time">{{ timeAgo(n.created_at) }}</span>
        </div>

        <button class="notif-delete" @click.stop="deleteNotif(n.id)" title="Supprimer">
  <svg viewBox="0 0 24 24">
    <path d="M3 6h18" />
    <path d="M8 6V4h8v2" />
    <path d="M19 6l-1 15H6L5 6" />
    <path d="M10 11v6" />
    <path d="M14 11v6" />
  </svg>
</button>
      </div>
    </div>

  </div>
</template>


<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/axios'

/* =====================================================
   STATE
===================================================== */
const notifications = ref([])
const unreadCount   = ref(0)
const loading       = ref(false)
const filter        = ref('all')


/* =====================================================
   FILTRES
===================================================== */
const filteredNotifications = computed(() => {
  if (filter.value === 'unread') {
    return notifications.value.filter(n => !n.is_read)
  }
  return notifications.value
})


/* =====================================================
   CHARGEMENT
===================================================== */
async function fetchNotifications() {
  loading.value = true
  try {
    const { data } = await api.get('/notifications')

    notifications.value = data.notifications || []
    unreadCount.value   = data.unread_count || 0

    console.log('🔔 Notifications:', data)

  } catch (e) {
    console.error('❌ Erreur:', e)
  } finally {
    loading.value = false
  }
}


/* =====================================================
   MARQUER COMME LUE
===================================================== */
async function markAsRead(notif) {
  if (notif.is_read) return

  try {
    await api.post(`/notifications/${notif.id}/read`)

    notif.is_read = true
    unreadCount.value = Math.max(0, unreadCount.value - 1)

  } catch (e) {
    console.error('❌ Erreur:', e)
  }
}


/* =====================================================
   MARQUER TOUT COMME LU
===================================================== */
async function markAllAsRead() {
  try {
    await api.post('/notifications/read-all')

    notifications.value.forEach(n => n.is_read = true)
    unreadCount.value = 0

  } catch (e) {
    console.error('❌ Erreur:', e)
  }
}


/* =====================================================
   SUPPRIMER
===================================================== */
async function deleteNotif(id) {
  if (!confirm('Supprimer cette notification ?')) return

  try {
    await api.delete(`/notifications/${id}`)
    notifications.value = notifications.value.filter(n => n.id !== id)
    fetchNotifications()
  } catch (e) {
    console.error('❌ Erreur:', e)
  }
}


/* =====================================================
   TIME AGO
===================================================== */
function timeAgo(date) {
  const diff = Math.floor((Date.now() - new Date(date)) / 1000)

  if (diff < 60)    return 'À l\'instant'
  if (diff < 3600)  return `Il y a ${Math.floor(diff / 60)} min`
  if (diff < 86400) return `Il y a ${Math.floor(diff / 3600)} h`
  return `Il y a ${Math.floor(diff / 86400)} j`
}


/* =====================================================
   INIT
===================================================== */
onMounted(fetchNotifications)
</script>


<style scoped>
* { box-sizing: border-box; }

.notifications-page { color: #172033; }

/* ================= HEADER ================= */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 20px;
  flex-wrap: wrap;
  gap: 15px;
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

.mark-all-btn {
  padding: 10px 18px;
  border: 1px solid #ddd6fe;
  border-radius: 9px;
  background: white;
  color: #7c3aed;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  font-family: inherit;
}

.mark-all-btn:hover {
  background: #f5f0ff;
  transform: translateY(-1px);
}

/* ================= FILTRES ================= */
.filters {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.filters button {
  padding: 9px 16px;
  border: 1px solid #e5e7eb;
  border-radius: 9px;
  background: white;
  color: #6b7280;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  font-family: inherit;
}

.filters button:hover {
  border-color: #ddd6fe;
  color: #7c3aed;
}

.filters button.active {
  background: linear-gradient(90deg, #9147ff, #7c3aed);
  border-color: transparent;
  color: white;
  box-shadow: 0 6px 16px rgba(124, 58, 237, 0.20);
}

/* ================= CHARGEMENT ================= */
.loading {
  text-align: center;
  padding: 80px;
  color: #6b7280;
}

/* ================= VIDE ================= */
.empty-state {
  background: white;
  border: 1px solid #e9e7ef;
  border-radius: 15px;
  padding: 60px 20px;
  text-align: center;
}

.empty-icon {
  font-size: 50px;
  margin-bottom: 15px;
}

.empty-state h3 {
  margin: 0 0 7px;
  font-size: 16px;
}

.empty-state p {
  margin: 0;
  color: #9ca3af;
  font-size: 13px;
}

/* ================= LISTE ================= */
.notif-list {
  background: white;
  border: 1px solid #e9e7ef;
  border-radius: 15px;
  padding: 10px;
  box-shadow: 0 8px 25px rgba(23, 32, 51, 0.04);
}

.notif-item {
  display: flex;
  gap: 15px;
  padding: 15px;
  border-radius: 10px;
  cursor: pointer;
  transition: 0.15s;
  position: relative;
}

.notif-item:hover {
  background: #faf9ff;
}

.notif-item.unread {
  background: #faf9ff;
  border-left: 3px solid #7c3aed;
}

.notif-icon {
  width: 44px;
  height: 44px;
  min-width: 44px;
  border-radius: 12px;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  transition: 0.2s;
}

.notif-icon.green   { background: #dcfce7; border-color: #86efac; }
.notif-icon.red     { background: #fee2e2; border-color: #fecaca; }
.notif-icon.orange  { background: #fef3c7; border-color: #fed7aa; }
.notif-icon.blue    { background: #dbeafe; border-color: #bfdbfe; }
.notif-icon.purple  { background: #f5f0ff; border-color: #e9ddff; }

.notif-content {
  flex: 1;
  min-width: 0;
}

.notif-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 4px;
}

.notif-content strong {
  font-size: 14px;
  color: #172033;
}

.unread-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #7c3aed;
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
}

.notif-content p {
  margin: 0;
  font-size: 13px;
  color: #6b7280;
  line-height: 1.5;
}

.notif-time {
  display: block;
  margin-top: 6px;
  font-size: 11px;
  color: #9ca3af;
}

.notif-delete {
  width: 32px;
  height: 32px;
  border: none;
  background: transparent;
  color: #9ca3af;
  font-size: 16px;
  cursor: pointer;
  border-radius: 8px;
  transition: 0.2s;
  opacity: 0;
  font-family: inherit;
}

.notif-item:hover .notif-delete {
  opacity: 1;
}

.notif-delete:hover {
  background: #fef2f2;
  color: #dc2626;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 600px) {
  .page-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .mark-all-btn {
    width: 100%;
  }

  .notif-delete {
    opacity: 1;
  }
}
/* ================= BUTTON ICON ================= */
.mark-all-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-icon {
  width: 16px;
  height: 16px;
  fill: none;
  stroke: currentColor;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
}

/* ================= EMPTY ICON ================= */
.empty-icon {
  width: 60px;
  height: 60px;
  margin: 0 auto 15px;
  border-radius: 50%;
  background: #f5f0ff;
  border: 1px solid #e9ddff;
  color: #7c3aed;
  display: flex;
  align-items: center;
  justify-content: center;
}

.empty-icon svg {
  width: 28px;
  height: 28px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
}

/* ================= NOTIF ICON SVG ================= */
.notif-icon svg {
  width: 20px;
  height: 20px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.notif-icon.green   { color: #15803d; }
.notif-icon.red     { color: #dc2626; }
.notif-icon.orange  { color: #b45309; }
.notif-icon.blue    { color: #1e40af; }
.notif-icon.purple  { color: #7c3aed; }

/* ================= DELETE BTN ================= */
.notif-delete {
  width: 32px;
  height: 32px;
  border: none;
  background: transparent;
  color: #9ca3af;
  cursor: pointer;
  border-radius: 8px;
  transition: 0.2s;
  opacity: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: inherit;
}

.notif-delete svg {
  width: 16px;
  height: 16px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.notif-item:hover .notif-delete {
  opacity: 1;
}

.notif-delete:hover {
  background: #fef2f2;
  color: #dc2626;
}
</style>