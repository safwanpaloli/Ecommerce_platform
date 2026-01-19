<template>
  <div class="index-container">
    <!-- Header/Navigation -->
    <nav class="navbar">
      <div class="nav-container">
        <div class="nav-logo">
          <NuxtLink to="/">Ecommerce</NuxtLink>
        </div>
        <div class="nav-icons">
        <NuxtLink to="/User/cart">
            <div class='cart'>Cart </div> 
        </NuxtLink>
        </div>
      </div>
    </nav>

    <!-- Search & Filter Section -->
    <section class="search-section">
      <div class="search-container">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search products..."
          class="search-input"
        />
        <button class="btn btn-primary">Search</button>
      </div>
      <div class="filter-options">
        <select v-model="selectedCategory" class="filter-select">
          <option value="">All Categories</option>
          <option value="Electronics">Electronics</option>
          <option value="Clothing">Clothing</option>
          <option value="Food">Food</option>
          <option value="Other">Other</option>
        </select>
        <select v-model="sortBy" class="filter-select">
          <option value="">Sort By</option>
          <option value="price-low">Price: Low to High</option>
          <option value="price-high">Price: High to Low</option>
          <option value="newest">Newest First</option>
        </select>
      </div>
    </section>

    <!-- Featured Products Section -->
    <section id="products" class="products-section">
      <h2>Featured Products</h2>
      <div v-if="products?.length > 0" class="products-grid">
        <div v-for="product in products" :key="product.id" class="product-card">
          <div class="product-image">
            <div class="image-placeholder">
                <img src="https://i.pravatar.cc/100" />
            </div>
            <span v-if="product.quantity > 0" class="stock-badge">In Stock</span>
            <span v-else class="stock-badge out-of-stock">Out of Stock</span>
          </div>
          <div class="product-info">
            <h3 class="product-name">{{ product.name }}</h3>
            <p class="product-category">{{ product.category }}</p>
            <p class="product-description">{{ product.description }}</p>
            <div class="product-footer">
              <span class="product-price">${{ product.price }}</span>
              <button @click="addCart" class="btn btn-small btn-add-cart">Add to Cart</button>
            </div>
          </div>
        </div>
      </div>
      <div v-else class="no-products">
        <p>No products found. Try adjusting your filters.</p>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { reactive } from 'vue'
import axios from 'axios'

const products = reactive([])
// Filters
const searchQuery = ref('')
const selectedCategory = ref('')
const sortBy = ref('')

async function getProducts()
{
    const {data: _products} = await axios.get('http://localhost:8000/api/getProducts')

    products.splice(0, products.length)
    _products.forEach((product: any) => {
        products.push(product)
    });
}

// Computed filtered products
const filteredProducts = computed(() => {
  if (searchQuery.value) {
    return products.filter(p =>
      p.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      p.description.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }
})

async function addCart(){
    await axios.post('http://localhost:8000/api/addToCart',{productID:1, quantity:1})
}

async function updateQuantity()
{
    await axios.put('http://localhost:8000/api/updateCart',{cartID:1, quantity:2})
}
await getProducts()
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Navbar */
.navbar {
  padding: 1rem 0;
  position: sticky;
  top: 0;
  z-index: 100;
  border-bottom: 1px solid #ddd;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 2rem;
}

.nav-logo a {
  font-size: 1.5rem;
  font-weight: bold;
  text-decoration: none;
}

.nav-menu {
  display: flex;
  list-style: none;
  gap: 2rem;
}

.nav-link {
  text-decoration: none;
}

.nav-icons {
  display: flex;
  gap: 1rem;
}

.icon-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
}

/* Hero Section */
.hero {
  display: flex;
  gap: 3rem;
  padding: 4rem 2rem;
  max-width: 1200px;
  margin: 2rem auto;
}

.hero-content {
  flex: 1;
}

.hero-content h1 {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.hero-content p {
  font-size: 1.3rem;
  margin-bottom: 2rem;
}

.hero-image {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
}

.hero-placeholder {
  font-size: 8rem;
}

/* Buttons */
.btn {
  padding: 0.75rem 1.5rem;
  border: 1px solid #999;
  border-radius: 5px;
  font-size: 1rem;
  cursor: pointer;
  background: white;
}

.btn-primary:hover {
  background: #f0f0f0;
}

.btn-small {
  padding: 0.5rem 1rem;
  font-size: 0.9rem;
}

.btn-add-cart {
  width: 100%;
  border: 1px solid #999;
  background: white;
}

.btn-add-cart:hover {
  background: #f0f0f0;
}

/* Categories Section */
.categories {
  padding: 3rem 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.categories h2 {
  text-align: center;
  font-size: 2rem;
  margin-bottom: 2rem;
}

.categories-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
}

.category-card {
  flex: 1;
  min-width: 200px;
  padding: 2rem;
  border: 1px solid #ddd;
  border-radius: 5px;
  text-align: center;
}

.category-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.category-card h3 {
  margin-bottom: 0.5rem;
}

/* Search & Filter Section */
.search-section {
  padding: 2rem;
  max-width: 1200px;
  margin: 0 auto 2rem;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.search-container {
  display: flex;
  gap: 1rem;
  margin-bottom: 2rem;
}

.search-input {
  flex: 1;
  padding: 0.75rem 1rem;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 1rem;
}

.filter-options {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.filter-select {
  padding: 0.75rem 1rem;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 1rem;
  background-color: white;
  cursor: pointer;
}

/* Products Section */
.products-section {
  padding: 3rem 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.products-section h2 {
  font-size: 2rem;
  margin-bottom: 2rem;
}

.products-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
}

.product-card {
  flex: 1;
  min-width: 250px;
  border: 1px solid #ddd;
  border-radius: 5px;
  overflow: hidden;
}

.product-image {
  position: relative;
  height: 200px;
  background: #f5f5f5;
  display: flex;
  align-items: center;
  justify-content: center;
}

.image-placeholder {
  font-size: 4rem;
}

.stock-badge {
  position: absolute;
  top: 10px;
  right: 10px;
  background: white;
  border: 1px solid #999;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.8rem;
}

.product-info {
  padding: 1.5rem;
}

.product-name {
  font-size: 1.1rem;
  margin-bottom: 0.5rem;
}

.product-category {
  font-size: 0.85rem;
  text-transform: uppercase;
  margin-bottom: 0.5rem;
}

.product-description {
  font-size: 0.9rem;
  margin-bottom: 1rem;
  line-height: 1.4;
}

.product-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.product-price {
  font-size: 1.5rem;
  font-weight: bold;
}

.no-products {
  text-align: center;
  padding: 3rem;
}

/* Newsletter Section */
.newsletter {
  padding: 3rem 2rem;
  text-align: center;
  margin-top: 3rem;
  border-top: 1px solid #ddd;
  border-bottom: 1px solid #ddd;
}

.newsletter h2 {
  font-size: 2rem;
  margin-bottom: 0.5rem;
}

.newsletter p {
  margin-bottom: 2rem;
  font-size: 1.1rem;
}

.newsletter-form {
  display: flex;
  gap: 1rem;
  max-width: 500px;
  margin: 0 auto;
}

.newsletter-input {
  flex: 1;
  padding: 0.75rem 1rem;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 1rem;
}

/* Footer */
.footer {
  padding: 3rem 2rem 1rem;
  margin-top: 3rem;
  border-top: 1px solid #ddd;
}

.footer-content {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  margin-bottom: 2rem;
}

.footer-section {
  flex: 1;
  min-width: 250px;
}

.footer-section h4 {
  margin-bottom: 1rem;
}

.footer-section ul {
  list-style: none;
}

.footer-section a {
  text-decoration: none;
  display: inline-block;
  margin-bottom: 0.5rem;
}

.social-links {
  display: flex;
  gap: 1rem;
}

.footer-bottom {
  text-align: center;
  padding-top: 2rem;
  border-top: 1px solid #ddd;
}

/* Responsive Design */
@media (max-width: 768px) {
  .nav-container {
    flex-direction: column;
    gap: 1rem;
  }

  .nav-menu {
    flex-direction: column;
    gap: 0.5rem;
  }

  .hero {
    flex-direction: column;
    padding: 2rem 1rem;
  }

  .hero-content h1 {
    font-size: 2rem;
  }

  .hero-placeholder {
    font-size: 5rem;
  }

  .search-container {
    flex-direction: column;
  }

  .filter-options {
    flex-direction: column;
  }

  .newsletter-form {
    flex-direction: column;
  }
}
</style>