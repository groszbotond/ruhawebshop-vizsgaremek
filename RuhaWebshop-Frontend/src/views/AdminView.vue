<template>
  <MainLayout>
    <section v-if="isChecking" class="section">
      <div class="container">
        <p class="text-muted">Jogosultság ellenőrzése...</p>
      </div>
    </section>

    <section v-else-if="isAdmin" class="section">
      <div class="container">
        <h1 class="page-title">Admin felület</h1>
        <p class="text-muted">Termékek, rendelések és statisztikák kezelése.</p>

        <div class="feature-grid" style="margin-top: 24px;">
          <article class="card feature-card">
            <h3>Termékek száma</h3>
            <p>Jelenleg {{ stats.products }} termék érhető el a rendszerben.</p>
          </article>

          <article class="card feature-card">
            <h3>Rendelések</h3>
            <p>{{ stats.orders }} rendelés érkezett be összesen.</p>
          </article>

          <article class="card feature-card">
            <h3>Felhasználók</h3>
            <p>{{ stats.users }} regisztrált felhasználó szerepel az adatbázisban.</p>
          </article>
        </div>

        <section class="section" style="padding-bottom: 0;">
          <h2 class="section-title">Termékkezelés</h2>

          <div class="card" style="padding: 20px;">
            <table>
              <thead>
              <tr style="text-align: left; border-bottom: 1px solid #ddd8cf;">
                <th style="padding: 12px 8px;">ID</th>
                <th style="padding: 12px 8px;">Név</th>
                <th style="padding: 12px 8px;">Ár</th>
                <th style="padding: 12px 8px;">Készlet</th>
                <th style="padding: 12px 8px;">Állapot</th>
              </tr>
              </thead>

              <tbody>
              <tr v-for="product in products" :key="product.id" style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px 8px;">{{ product.id }}</td>
                <td style="padding: 12px 8px;">{{ product.name }}</td>
                <td style="padding: 12px 8px;">{{ product.price }} Ft</td>
                <td style="padding: 12px 8px;">{{ product.stock }}</td>
                <td style="padding: 12px 8px;">
                  <span class="badge">{{ product.status }}</span>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import MainLayout from '../layouts/MainLayout.vue'

const router = useRouter()

const isChecking = ref(true)
const isAdmin = ref(false)

const stats = {
  products: 24,
  orders: 12,
  users: 8,
}

const products = [
  { id: 1, name: 'Fekete póló', price: 5990, stock: 18, status: 'Aktív' },
  { id: 2, name: 'Bézs pulóver', price: 12990, stock: 7, status: 'Aktív' },
  { id: 3, name: 'Kék farmer', price: 14990, stock: 4, status: 'Alacsony készlet' },
]

onMounted(() => {
  const user = JSON.parse(localStorage.getItem('user'))

  if (!user || !user.email || !user.email.endsWith('@admin.hu')) {
    router.push('/')
    return
  }

  isAdmin.value = true
  isChecking.value = false
})
</script>