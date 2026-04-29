<template>
  <section class="profile-section">
    <div class="profile-card">
      <h1>Profil</h1>

      <div v-if="user">
        <p><strong>Név:</strong> {{ user.name }}</p>
        <p><strong>Email:</strong> {{ user.email }}</p>

        <button @click="logoutUser">Kijelentkezés</button>
      </div>

      <div v-else>
        <p>Nincs bejelentkezett felhasználó.</p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const user = ref(null)

onMounted(() => {
  const savedUser = localStorage.getItem('user')

  if (savedUser) {
    user.value = JSON.parse(savedUser)
  } else {
    router.push('/login')
  }
})

const logoutUser = () => {
  localStorage.removeItem('user')
  router.push('/login')
}
</script>

<style scoped>
.profile-section {
  padding: 48px 16px;
  display: flex;
  justify-content: center;
}

.profile-card {
  width: 100%;
  max-width: 700px;
  background: #fff;
  padding: 32px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

button {
  margin-top: 20px;
  padding: 12px 20px;
  background: #111;
  color: #fff;
  border: 0;
  border-radius: 10px;
  cursor: pointer;
}
</style>