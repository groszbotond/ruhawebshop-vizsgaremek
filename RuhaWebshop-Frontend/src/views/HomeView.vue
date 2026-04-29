<template>
  <MainLayout>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-content">
          <span class="badge">Új kollekció</span>
          <h1>Stílusos ruhák minden alkalomra.</h1>
          <p>
            Modern, letisztult és mobilbarát ruha webshop, ahol gyorsan böngészheted
            a termékeket, kosárba teheted a kiválasztott darabokat, és egyszerűen
            kezelheted a rendeléseidet.
          </p>

          <div class="hero-actions">
            <router-link to="/products" class="btn">Termékek megtekintése</router-link>
            <router-link to="/cart" class="btn btn-outline">Kosár megnyitása</router-link>
          </div>

          <div class="info-strip">
            <div class="info-item">
              <strong>Prémium kínálat</strong>
              <span class="text-muted">Válogatott női és férfi ruházat</span>
            </div>
            <div class="info-item">
              <strong>Valódi webshop flow</strong>
              <span class="text-muted">Terméklista, kosár, részletező és admin nézet</span>
            </div>
            <div class="info-item">
              <strong>Mobilbarát felület</strong>
              <span class="text-muted">Telefonon és asztali gépen is kényelmes</span>
            </div>
          </div>
        </div>

        <div class="hero-panel hero-gallery">
          <img src="http://127.0.0.1:8000/images/fekete_polo.jpg" alt="Fekete póló" />
          <img src="http://127.0.0.1:8000/images/bezs_pulover.jpg" alt="Bézs kapucnis pulóver" />
          <img src="http://127.0.0.1:8000/images/kek_farmer.jpg" alt="Kék farmer" />
          <img src="http://127.0.0.1:8000/images/szurke_kabat.jpg" alt="Szürke kabát" />
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <h2 class="section-title">Mi érhető el a rendszerben?</h2>

        <div class="feature-grid">
          <article class="card feature-card">
            <h3>Vásárlói felület</h3>
            <p>Főoldal, terméklista, termékrészletező és kosár oldal a webshop használatához.</p>
          </article>

          <article class="card feature-card">
            <h3>Admin nézet</h3>
            <p>Alap kezelőfelület statisztikákkal és terméklistával a rendszer bemutatásához.</p>
          </article>

          <article class="card feature-card">
            <h3>Bővíthető backend kapcsolat</h3>
            <p>A nézetek később közvetlenül ráköthetők Laravel REST API végpontokra.</p>
          </article>
        </div>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import MainLayout from '../layouts/MainLayout.vue'
</script>

<style scoped>
.hero-gallery {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.hero-gallery img {
  width: 100%;
  aspect-ratio: 1 / 1;
  object-fit: cover;
  border-radius: 20px;
  display: block;
}
</style>