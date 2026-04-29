<template>
  <MainLayout>
    <section class="section">
      <div class="container">
        <h1 class="page-title">Termékek</h1>
        <p class="text-muted">Példa terméklista a webshop megjelenítéséhez.</p>

        <div class="filters-bar">
          <input
              class="input"
              type="text"
              placeholder="Keresés terméknév alapján"
              v-model="searchQuery"
          />

          <select v-model="selectedCategory">
            <option value="">Minden kategória</option>
            <option value="Pólók">Pólók</option>
            <option value="Pulóverek">Pulóverek</option>
            <option value="Nadrágok">Nadrágok</option>
            <option value="Kabátok">Kabátok</option>
          </select>
        </div>

        <div class="product-grid" v-if="filteredProducts.length">
          <article class="card product-card" v-for="product in filteredProducts" :key="product.id">
            <div class="product-image">
              <img :src="product.image" :alt="product.name" />
            </div>

            <div class="product-body">
              <h2 class="product-title">{{ product.name }}</h2>
              <p class="product-description">{{ product.description }}</p>

              <div class="product-meta">
                <span class="product-price">{{ product.price }} Ft</span>
                <span class="stock-label" :class="{ 'stock-low': product.stock <= 5 }">
                  Készlet: {{ product.stock }} db
                </span>
              </div>

              <div class="product-actions">
                <router-link class="btn btn-small" :to="`/products/${product.id}`">
                  Részletek
                </router-link>

                <button class="btn btn-outline btn-small" @click="cartStore.addToCart(product)">
                  Kosárhoz
                </button>
              </div>
            </div>
          </article>
        </div>

        <div v-else class="empty-state">
          <p>Nincs találat a megadott szűrésre.</p>
        </div>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import MainLayout from '../layouts/MainLayout.vue'
import { useCartStore } from '../stores/cart'

const cartStore = useCartStore()
const searchQuery = ref('')
const selectedCategory = ref('')

const products = [
  {
    id: 1,
    name: 'Fekete póló',
    category: 'Pólók',
    description: 'Letisztult, kényelmes pamut póló mindennapi viselethez.',
    price: 5990,
    stock: 18,
    image: 'http://127.0.0.1:8000/images/fekete_polo.jpg',
  },
  {
    id: 2,
    name: 'Bézs kapucnis pulóver',
    category: 'Pulóverek',
    description: 'Puha anyagból készült, modern szabású pulóver.',
    price: 12990,
    stock: 7,
    image: 'http://127.0.0.1:8000/images/bezs_pulover.jpg',
  },
  {
    id: 3,
    name: 'Kék farmer',
    category: 'Nadrágok',
    description: 'Klasszikus fazon, rugalmas és kényelmes viselet.',
    price: 14990,
    stock: 4,
    image: 'http://127.0.0.1:8000/images/kek_farmer.jpg',
  },
  {
    id: 4,
    name: 'Szürke kabát',
    category: 'Kabátok',
    description: 'Átmeneti kabát elegáns és hétköznapi megjelenéshez.',
    price: 22990,
    stock: 12,
    image: 'http://127.0.0.1:8000/images/szurke_kabat.jpg',
  },
]

const filteredProducts = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()

  return products.filter(product => {
    const matchesSearch = !query || product.name.toLowerCase().includes(query)
    const matchesCategory =
        !selectedCategory.value || product.category === selectedCategory.value

    return matchesSearch && matchesCategory
  })
})
</script>