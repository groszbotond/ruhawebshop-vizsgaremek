<template>
  <div>
    <div class="topbar">
      <div class="container">
        <span>Ingyenes szállítás 25 000 Ft felett</span>
        <span>Új kollekció • Tavaszi ajánlatok</span>
      </div>
    </div>

    <header class="site-header">
      <div class="container header-row">
        <router-link to="/" class="logo">Ruha<span>Shop</span></router-link>

        <nav class="nav">
          <router-link to="/">Főoldal</router-link>
          <router-link to="/products">Termékek</router-link>
          <router-link to="/cart">Kosár</router-link>

          <router-link v-if="isAdmin" to="/admin">Admin</router-link>

          <router-link v-if="!isLoggedIn" to="/login">Bejelentkezés</router-link>
          <router-link v-if="!isLoggedIn" to="/register">Regisztráció</router-link>

          <button v-if="isLoggedIn" @click="logout" class="nav-logout">
            Kijelentkezés
          </button>
        </nav>
      </div>
    </header>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const user = ref(null)

onMounted(() => {
  const storedUser = localStorage.getItem('user')
  user.value = storedUser ? JSON.parse(storedUser) : null
})

const isLoggedIn = computed(() => !!user.value)

const isAdmin = computed(() => {
  return !!user.value?.email && user.value.email.endsWith('@admin.hu')
})

const logout = () => {
  localStorage.removeItem('user')
  localStorage.removeItem('token')
  user.value = null
  router.push('/')
}
</script>