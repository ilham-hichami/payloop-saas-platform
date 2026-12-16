<template>
  <div class="clients-page">

    <!-- HEADER -->
    <div class="page-header">

      <div>
        <div class="page-label">
          Gestion des clients
        </div>

        <h1>Clients</h1>

        <p>
          Gérez les clients de votre entreprise.
        </p>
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

        Créer un client
      </button>

    </div>


    <!-- ================= FORMULAIRE ================= -->

    <div
      v-if="showForm"
      class="form-card"
    >

      <div class="form-header">

        <div>
          <h2>Créer un client</h2>

          <p>
            Renseignez les informations du nouveau client.
          </p>
        </div>

        <button
          class="close-btn"
          @click="closeForm"
        >
          <svg viewBox="0 0 24 24">
            <path d="M6 6l12 12" />
            <path d="M18 6L6 18" />
          </svg>
        </button>

      </div>


      <!-- FORM -->
      <form @submit.prevent="createClient">

        <!-- INFORMATIONS PERSONNELLES -->
        <div class="form-section">

          <h3>Informations personnelles</h3>

          <div class="form-grid">

            <!-- NOM -->
            <div class="form-group">

              <label>
                Nom <span>*</span>
              </label>

              <input
                v-model="form.lastName"
                type="text"
                placeholder="Ex : El Amrani"
                required
              />

            </div>


            <!-- PRÉNOM -->
            <div class="form-group">

              <label>
                Prénom <span>*</span>
              </label>

              <input
                v-model="form.firstName"
                type="text"
                placeholder="Ex : Sara"
                required
              />

            </div>


            <!-- EMAIL -->
            <div class="form-group">

              <label>
                Email
              </label>

              <input
                v-model="form.email"
                type="email"
                placeholder="Ex : sara@email.com"
              />

            </div>


            <!-- TELEPHONE -->
            <div class="form-group">

              <label>
                Téléphone
              </label>

              <input
                v-model="form.phone"
                type="tel"
                placeholder="Ex : 0612345678"
              />

            </div>

          </div>

        </div>


        <!-- INFORMATIONS SUPPLÉMENTAIRES -->
        <div class="form-section">

          <h3>Informations supplémentaires</h3>

          <div class="form-grid">

            <!-- CIN -->
            <div class="form-group">

              <label>
                CIN
              </label>

              <input
                v-model="form.cin"
                type="text"
                placeholder="Ex : AB123456"
              />

            </div>


            <!-- DATE DE NAISSANCE -->
            <div class="form-group">

              <label>
                Date de naissance
              </label>

              <input
                v-model="form.birthDate"
                type="date"
              />

            </div>


            <!-- ADRESSE -->
            <div class="form-group full">

              <label>
                Adresse
              </label>

              <input
                v-model="form.address"
                type="text"
                placeholder="Ex : 12 Rue Mohammed V, Laâyoune"
              />

            </div>


            <!-- VILLE -->
            <div class="form-group">

              <label>
                Ville
              </label>

              <input
                v-model="form.city"
                type="text"
                placeholder="Ex : Laâyoune"
              />

            </div>


            <!-- CODE POSTAL -->
            <div class="form-group">

              <label>
                Code postal
              </label>

              <input
                v-model="form.postalCode"
                type="text"
                placeholder="Ex : 70000"
              />

            </div>

          </div>

        </div>


        <!-- ACTIONS -->
        <div class="form-actions">

          <button
            type="button"
            class="secondary-btn"
            @click="closeForm"
          >
            Annuler
          </button>

          <button
            type="submit"
            class="primary-btn"
          >
            <svg viewBox="0 0 24 24">
              <path d="M5 12l4 4L19 6" />
            </svg>

            Enregistrer le client
          </button>

        </div>

      </form>

    </div>


    <!-- ================= LISTE CLIENTS ================= -->

    <div
      v-else
      class="clients-card"
    >

      <div class="card-header">

        <div>
          <h2>Liste des clients</h2>

          <p>
            {{ clients.length }} client(s) enregistré(s)
          </p>
        </div>

      </div>


      <!-- EMPTY -->
      <div
        v-if="clients.length === 0"
        class="empty-state"
      >

        <div class="empty-icon">

          <svg viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
          </svg>

        </div>

        <h3>
          Aucun client
        </h3>

        <p>
          Commencez par créer votre premier client.
        </p>

        <button
          class="primary-btn"
          @click="openCreateForm"
        >
          <svg viewBox="0 0 24 24">
            <path d="M12 5v14" />
            <path d="M5 12h14" />
          </svg>

          Créer mon premier client
        </button>

      </div>


      <!-- TABLE -->
      <div
        v-else
        class="table-container"
      >

        <table>

          <thead>
            <tr>
              <th>Client</th>
              <th>Email</th>
              <th>Téléphone</th>
              <th>Ville</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>

            <tr
              v-for="client in clients"
              :key="client.id"
            >

              <td>
                <div class="client-cell">

                  <div class="client-avatar">
                    {{ client.firstName.charAt(0) }}
                  </div>

                  <div>
                    <strong>
                      {{ client.firstName }}
                      {{ client.lastName }}
                    </strong>

                    <span>
                      {{ client.cin || 'CIN non renseignée' }}
                    </span>
                  </div>

                </div>
              </td>

              <td>
                {{ client.email || '—' }}
              </td>

              <td>
                {{ client.phone || '—' }}
              </td>

              <td>
                {{ client.city || '—' }}
              </td>

              <td>

                <div class="actions">

                  <button
                    class="action-btn"
                    title="Modifier"
                    @click="editClient(client)"
                  >
                    <svg viewBox="0 0 24 24">
                      <path d="M12 20h9" />
                      <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                    </svg>
                  </button>

                  <button
                    class="action-btn delete"
                    title="Supprimer"
                    @click="deleteClient(client.id)"
                  >
                    <svg viewBox="0 0 24 24">
                      <path d="M3 6h18" />
                      <path d="M8 6V4h8v2" />
                      <path d="M19 6l-1 15H6L5 6" />
                      <path d="M10 11v6" />
                      <path d="M14 11v6" />
                    </svg>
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

/* ===============================
   ÉTAT
================================ */
const showForm       = ref(false)
const editingClientId = ref(null)
const clients        = ref([])
const loading        = ref(false)
const saving         = ref(false)
const errors         = ref({})   // erreurs de validation 422
const globalError    = ref('')

const emptyForm = () => ({
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  cin: '',
  birthDate: '',
  address: '',
  city: '',
  postalCode: ''
})

const form = ref(emptyForm())

/* ===============================
   MAPPING API <-> UI
================================ */
// Backend (snake_case) -> Frontend (camelCase)
function fromApi(c) {
  return {
    id:         c.id,
    firstName:  c.first_name  ?? '',
    lastName:   c.last_name   ?? '',
    email:      c.email       ?? '',
    phone:      c.phone       ?? '',
    cin:        c.cin         ?? '',
    birthDate:  c.birth_date  ?? '',
    address:    c.address     ?? '',
    city:       c.city        ?? '',
    postalCode: c.postal_code ?? ''
  }
}

// Frontend (camelCase) -> Backend (snake_case)
function toApi(f) {
  return {
    first_name:  f.firstName,
    last_name:   f.lastName,
    email:       f.email       || null,
    phone:       f.phone       || null,
    cin:         f.cin         || null,
    birth_date:  f.birthDate   || null,
    address:     f.address     || null,
    city:        f.city        || null,
    postal_code: f.postalCode  || null
  }
}

/* ===============================
   CHARGEMENT LISTE
================================ */
async function fetchClients() {

  loading.value = true

  try {

    const { data } = await api.get('/clients')

    const list = Array.isArray(data) ? data : (data.data ?? [])

    // ✅ snake_case → camelCase pour le template
    clients.value = list.map(c => ({
      id:         c.id,
      firstName:  c.first_name  ?? '',
      lastName:   c.last_name   ?? '',
      email:      c.email       ?? '',
      phone:      c.phone       ?? '',
      cin:        c.cin         ?? '',
      birthDate:  c.birth_date  ?? '',
      address:    c.address     ?? '',
      city:       c.city        ?? '',
      postalCode: c.postal_code ?? '',
    }))

  } catch (error) {

    console.error('Erreur chargement clients :', error)
    globalError.value = error.response?.data?.message || 'Erreur de chargement.'

  } finally {
    loading.value = false
  }
}

onMounted(fetchClients)



/* ===============================
   FORMULAIRE
================================ */
function openCreateForm() {
  editingClientId.value = null
  form.value = emptyForm()
  errors.value = {}
  globalError.value = ''
  showForm.value = true
}

function closeForm() {
  showForm.value = false
  editingClientId.value = null
  form.value = emptyForm()
  errors.value = {}
  globalError.value = ''
}

function editClient(client) {
  editingClientId.value = client.id
  form.value = { ...client }
  errors.value = {}
  globalError.value = ''
  showForm.value = true
}

/* ===============================
   CRÉER / MODIFIER
================================ */
async function createClient() {

  if (!form.value.firstName.trim() || !form.value.lastName.trim()) {
    alert('Veuillez renseigner le nom et le prénom.')
    return
  }

  saving.value = true
  errors.value = {}
  globalError.value = ''

  // ✅ Mapping camelCase → snake_case pour Laravel
  const payload = {
    first_name:  form.value.firstName.trim(),
    last_name:   form.value.lastName.trim(),
    email:       form.value.email       || null,
    phone:       form.value.phone       || null,
    cin:         form.value.cin         || null,
    birth_date:  form.value.birthDate   || null,
    address:     form.value.address     || null,
    city:        form.value.city        || null,
    postal_code: form.value.postalCode  || null,
  }

  console.log('POST /clients payload:', payload)

  try {

    if (editingClientId.value !== null) {

      // MODIFICATION
      await api.put(`/clients/${editingClientId.value}`, payload)

    } else {

      // CRÉATION
      await api.post('/clients', payload)

    }

    await fetchClients()
    closeForm()

  } catch (error) {

    console.error('=== ERREUR API ===')
    console.error('Status:', error.response?.status)
    console.error('Data:', error.response?.data)

    // Erreurs de validation Laravel (422)
    if (error.response?.status === 422) {

      const errs = error.response.data.errors || {}

      const messages = Object.entries(errs)
        .map(([field, msgs]) => `• ${field}: ${msgs.join(', ')}`)
        .join('\n')

      alert('Erreurs de validation :\n\n' + messages)

      // Mapping snake_case → camelCase pour l'affichage dans le formulaire
      const map = {
        first_name:  'firstName',
        last_name:   'lastName',
        birth_date:  'birthDate',
        postal_code: 'postalCode',
      }

      const newErrors = {}
      for (const [key, msgs] of Object.entries(errs)) {
        newErrors[map[key] || key] = msgs[0]
      }
      errors.value = newErrors

    } else {
      alert(error.response?.data?.message || 'Une erreur est survenue.')
    }

  } finally {
    saving.value = false
  }
}

/* ===============================
   SUPPRIMER
================================ */
async function deleteClient(id) {
  if (!confirm('Voulez-vous vraiment supprimer ce client ?')) return

  try {
    await api.delete(`/clients/${id}`)
    clients.value = clients.value.filter(c => c.id !== id)
  } catch (e) {
    alert(extractError(e))
  }
}

/* ===============================
   GESTION ERREURS
================================ */
function handleApiError(e) {
  if (e.response?.status === 422) {
    // Erreurs de validation : { errors: { field: [msg] } }
    const raw = e.response.data?.errors ?? {}
    const map = {}
    for (const key in raw) {
      map[toCamel(key)] = raw[key][0]
    }
    errors.value = map
  } else {
    globalError.value = extractError(e)
  }
}

function extractError(e) {
  return (
    e.response?.data?.message ||
    e.response?.data?.error   ||
    e.message                 ||
    'Une erreur est survenue.'
  )
}

function toCamel(s) {
  return s.replace(/_([a-z])/g, (_, c) => c.toUpperCase())
}
</script>


<style scoped>

* {
  box-sizing: border-box;
}


/* =====================================
   PAGE
===================================== */

.clients-page {
  min-height: 100%;
  color: #172033;
}


/* =====================================
   HEADER
===================================== */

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


/* =====================================
   BUTTONS
===================================== */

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

  background:
    linear-gradient(
      90deg,
      #9147ff,
      #7c3aed
    );

  box-shadow:
    0 7px 18px rgba(124,58,237,.18);
}

.primary-btn:hover {
  transform: translateY(-1px);

  box-shadow:
    0 10px 25px rgba(124,58,237,.28);
}

.primary-btn svg,
.secondary-btn svg {
  width: 17px;
  height: 17px;

  fill: none;

  stroke: currentColor;

  stroke-width: 1.9;

  stroke-linecap: round;

  stroke-linejoin: round;
}

.secondary-btn {
  border: 1px solid #ddd6fe;

  background: white;

  color: #7c3aed;
}

.secondary-btn:hover {
  background: #f5f0ff;
}


/* =====================================
   FORM CARD
===================================== */

.form-card,
.clients-card {
  background: white;

  border: 1px solid #e9e7ef;

  border-radius: 15px;

  box-shadow:
    0 8px 25px rgba(23,32,51,.04);
}


/* =====================================
   FORM HEADER
===================================== */

.form-header {
  padding: 23px 25px;

  border-bottom: 1px solid #f0eef4;

  display: flex;

  align-items: center;

  justify-content: space-between;
}

.form-header h2 {
  margin: 0;

  font-size: 18px;
}

.form-header p {
  margin: 6px 0 0;

  color: #9ca3af;

  font-size: 12px;
}

.close-btn {
  width: 38px;
  height: 38px;

  border-radius: 9px;

  border: 1px solid #e5e7eb;

  background: white;

  color: #6b7280;

  cursor: pointer;

  display: flex;
  align-items: center;
  justify-content: center;
}

.close-btn:hover {
  background: #fef2f2;

  color: #dc2626;
}

.close-btn svg {
  width: 18px;
  height: 18px;

  fill: none;

  stroke: currentColor;

  stroke-width: 1.8;

  stroke-linecap: round;
}


/* =====================================
   FORM
===================================== */

.form-card form {
  padding: 25px;
}

.form-section {
  padding-bottom: 25px;

  margin-bottom: 25px;

  border-bottom: 1px solid #f0eef4;
}

.form-section:last-of-type {
  border-bottom: none;

  margin-bottom: 0;
}

.form-section h3 {
  margin: 0 0 18px;

  font-size: 14px;

  color: #172033;
}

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

.form-group.full {
  grid-column: 1 / -1;
}

.form-group label {
  font-size: 12px;

  font-weight: 600;

  color: #374151;
}

.form-group label span {
  color: #dc2626;
}

.form-group input {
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

.form-group input::placeholder {
  color: #b0b5bf;
}

.form-group input:focus {
  border-color: #a78bfa;

  box-shadow:
    0 0 0 3px rgba(124,58,237,.08);
}


/* =====================================
   FORM ACTIONS
===================================== */

.form-actions {
  display: flex;

  justify-content: flex-end;

  gap: 10px;

  padding-top: 5px;
}


/* =====================================
   CLIENT LIST
===================================== */

.clients-card {
  padding: 22px;
}

.card-header {
  display: flex;

  justify-content: space-between;

  align-items: center;

  margin-bottom: 20px;
}

.card-header h2 {
  margin: 0;

  font-size: 17px;
}

.card-header p {
  margin: 5px 0 0;

  color: #9ca3af;

  font-size: 12px;
}


/* =====================================
   TABLE
===================================== */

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

  border-bottom: 1px solid #f0f0f0;

  font-size: 13px;
}

th {
  color: #9ca3af;

  font-size: 11px;

  font-weight: 600;
}

.client-cell {
  display: flex;

  align-items: center;

  gap: 10px;
}

.client-avatar {
  width: 36px;
  height: 36px;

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

.client-cell strong {
  font-size: 12px;
}

.client-cell span {
  margin-top: 3px;

  color: #9ca3af;

  font-size: 10px;
}


/* =====================================
   ACTIONS
===================================== */

.actions {
  display: flex;

  gap: 6px;
}

.action-btn {
  width: 34px;
  height: 34px;

  border-radius: 8px;

  border: 1px solid #e5e7eb;

  background: white;

  color: #7c3aed;

  display: flex;

  align-items: center;
  justify-content: center;

  cursor: pointer;
}

.action-btn:hover {
  background: #f5f0ff;

  border-color: #ddd6fe;
}

.action-btn.delete {
  color: #dc2626;
}

.action-btn.delete:hover {
  background: #fef2f2;

  border-color: #fecaca;
}

.action-btn svg {
  width: 16px;
  height: 16px;

  fill: none;

  stroke: currentColor;

  stroke-width: 1.7;

  stroke-linecap: round;

  stroke-linejoin: round;
}


/* =====================================
   EMPTY
===================================== */

.empty-state {
  text-align: center;

  padding: 65px 20px;
}

.empty-icon {
  width: 65px;
  height: 65px;

  margin: 0 auto 15px;

  border-radius: 16px;

  background: #f5f0ff;

  border: 1px solid #e9ddff;

  color: #7c3aed;

  display: flex;

  align-items: center;
  justify-content: center;
}

.empty-icon svg {
  width: 30px;
  height: 30px;

  fill: none;

  stroke: currentColor;

  stroke-width: 1.7;

  stroke-linecap: round;

  stroke-linejoin: round;
}

.empty-state h3 {
  margin: 0 0 7px;

  font-size: 16px;
}

.empty-state p {
  margin: 0 0 20px;

  color: #9ca3af;

  font-size: 13px;
}


/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 700px) {

  .page-header {
    align-items: flex-start;

    flex-direction: column;

    gap: 18px;
  }

  .form-grid {
    grid-template-columns: 1fr;
  }

  .form-group.full {
    grid-column: auto;
  }

  .form-actions {
    flex-direction: column-reverse;
  }

  .form-actions button {
    width: 100%;
  }

}

</style>