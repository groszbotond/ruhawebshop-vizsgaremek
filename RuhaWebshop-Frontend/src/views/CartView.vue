<template>
  <MainLayout>
    <section class="section">
      <div class="container">
        <h1 class="page-title">Kosár</h1>
        <p class="text-muted">Itt láthatod a kosárba helyezett termékeket.</p>

        <div v-if="cartItems.length" class="cart-layout">
          <div class="cart-items">
            <article
              v-for="item in cartItems"
              :key="item.id"
              class="card cart-item"
            >
              <div class="cart-item-image">
                <img :src="item.image" :alt="item.name" />
              </div>

              <div class="cart-item-content">
                <div class="cart-item-top">
                  <div>
                    <h2 class="product-title">{{ item.name }}</h2>
                    <p class="product-description">{{ item.description }}</p>
                  </div>

                  <button class="remove-btn" @click="cartStore.removeFromCart(item.id)">
                    Törlés
                  </button>
                </div>

                <div class="cart-item-bottom">
                  <div class="quantity-box">
                    <button @click="cartStore.decreaseQuantity(item.id)">-</button>
                    <span>{{ item.quantity }}</span>
                    <button @click="cartStore.increaseQuantity(item.id)">+</button>
                  </div>

                  <strong class="product-price">
                    {{ item.price * item.quantity }} Ft
                  </strong>
                </div>
              </div>
            </article>
          </div>

          <aside class="card cart-summary">
            <h2 class="section-title">Összesítés</h2>

            <div class="summary-row">
              <span>Tételek száma</span>
              <strong>{{ totalItems }} db</strong>
            </div>

            <div class="summary-row">
              <span>Végösszeg</span>
              <strong class="product-price">{{ totalPrice }} Ft</strong>
            </div>

            <button class="full-width-btn">Tovább a fizetéshez</button>
            <button class="btn btn-outline full-width-btn" @click="cartStore.clearCart()">
              Kosár ürítése
            </button>
          </aside>
        </div>

        <div v-else class="empty-state card empty-cart-card">
          <h2>A kosár üres</h2>
          <p>Adj hozzá termékeket a terméklistából vagy a termék részletező oldalról.</p>
          <router-link to="/products" class="btn">Termékek megtekintése</router-link>
        </div>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import { computed } from 'vue'
import MainLayout from '../layouts/MainLayout.vue'
import { useCartStore } from '../stores/cart'

const cartStore = useCartStore()

const cartItems = computed(() => cartStore.items)
const totalItems = computed(() => cartStore.totalItems)
const totalPrice = computed(() => cartStore.totalPrice)
</script>