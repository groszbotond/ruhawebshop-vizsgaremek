<template>
  <MainLayout>
    <section class="section" v-if="product">
      <div class="container">
        <div class="product-detail">
          <div class="card product-gallery">
            <img :src="product.image" :alt="product.name" />
          </div>

          <div class="card product-summary">
            <span class="badge">Kiemelt termék</span>
            <h1>{{ product.name }}</h1>

            <p class="text-muted">
              {{ product.description }}
            </p>

            <div class="price-row">
              <strong>{{ product.price }} Ft</strong>
              <span class="text-muted">Raktáron • {{ product.stock }} db</span>
            </div>

            <div class="form-group">
              <label>Méret</label>
              <select>
                <option>S</option>
                <option>M</option>
                <option>L</option>
                <option>XL</option>
              </select>
            </div>

            <div class="detail-actions">
              <button @click="addProductToCart">Kosárba</button>
              <router-link to="/cart" class="btn btn-outline">Kosár megnyitása</router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" v-else>
      <div class="container">
        <p>A termék nem található.</p>
      </div>
    </section>
  </MainLayout>
</template>
<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import MainLayout from '../layouts/MainLayout.vue'
import { useCartStore } from '../stores/cart'

const cartStore = useCartStore()
const route = useRoute()

const products = [
  {
    id: 1,
    name: 'Fekete póló',
    description:
        'Kiváló minőségű, modern szabású póló, amely hétköznapi és elegánsabb szettekhez is jól illeszkedik.',
    price: 5990,
    stock: 18,
    image: 'http://127.0.0.1:8000/images/fekete_polo.jpg',
  },
  {
    id: 2,
    name: 'Bézs kapucnis pulóver',
    description: 'Puha anyagból készült, modern szabású pulóver.',
    price: 12990,
    stock: 7,
    image: 'http://127.0.0.1:8000/images/bezs_pulover.jpg',
  },
  {
    id: 3,
    name: 'Kék farmer',
    description: 'Klasszikus fazon, rugalmas és kényelmes viselet.',
    price: 14990,
    stock: 4,
    image: 'http://127.0.0.1:8000/images/kek_farmer.jpg',
  },
  {
    id: 4,
    name: 'Szürke kabát',
    description: 'Átmeneti kabát elegáns és hétköznapi megjelenéshez.',
    price: 22990,
    stock: 12,
    image: 'http://127.0.0.1:8000/images/szurke_kabat.jpg',
  },
]

const product = computed(() =>
    products.find(p => p.id === Number(route.params.id))
)

const addProductToCart = () => {
  if (product.value) {
    cartStore.addToCart(product.value)
  }
}
</script>