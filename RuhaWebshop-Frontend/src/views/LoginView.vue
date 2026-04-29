<template>
  <section class="auth-section">
    <div class="auth-card">
      <h1>Bejelentkezés</h1>
      <p>Lépj be a fiókodba a rendeléseid, profilod és admin funkciók kezeléséhez.</p>

      <form @submit.prevent="loginUser">
        <div class="form-group">
          <label for="email">Email cím</label>
          <input id="email" v-model="form.email" type="email" placeholder="pelda@mail.hu" />
        </div>

        <div class="form-group">
          <label for="password">Jelszó</label>
          <input id="password" v-model="form.password" type="password" placeholder="••••••••" />
        </div>

        <button type="submit">Belépés</button>

        <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
      </form>
    </div>
  </section>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

const form = reactive({
  email: '',
  password: '',
})

const errorMessage = ref('')

const loginUser = async () => {
  errorMessage.value = ''

  try {
    const response = await axios.post('http://127.0.0.1:8000/api/v1/login', {
      email: form.email,
      password: form.password,
    })

    localStorage.setItem('user', JSON.stringify(response.data.user))
    router.push('/profile')
  } catch (error) {
    if (error.response?.data?.errors?.email?.[0]) {
      errorMessage.value = error.response.data.errors.email[0]
    } else if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Hiba történt a bejelentkezés során.'
    }
  }
}
</script>

<style scoped>
.auth-section {
  padding: 48px 16px;
  display: flex;
  justify-content: center;
}

.auth-card {
  width: 100%;
  max-width: 420px;
  background: #fff;
  padding: 32px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.form-group {
  margin-bottom: 16px;
}

.form-group input {
  width: 100%;
  padding: 12px;
  border: 1px solid #ddd;
  border-radius: 10px;
}

button {
  padding: 12px 20px;
  background: #111;
  color: #fff;
  border: 0;
  border-radius: 10px;
  cursor: pointer;
}

.error {
  color: #c0392b;
  margin-top: 14px;
}
</style>