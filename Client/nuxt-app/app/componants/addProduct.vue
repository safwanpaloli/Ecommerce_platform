<template>
  <div class="add-product">
    <h2>Add Product</h2>
          <!-- Product Name -->
      <div class="form-group">
        <label>Product Name</label>
        <input
          type="text"
          v-model="product.name"
          placeholder="Enter product name"
          required
        />
      </div>

      <!-- Quantity -->
      <div class="form-group">
        <label>Quantity</label>
        <input
          type="number"
          v-model="product.quantity"
          min="1"
          placeholder="Enter quantity"
          required
        />
      </div>

      <!-- Price -->
      <div class="form-group">
        <label>Price</label>
        <input
          type="number"
          v-model="product.price"
          min="0"
          step="0.01"
          placeholder="Enter price"
          required
        />
      </div>

      <!-- Category -->
      <div class="form-group">
        <label>Category</label>
        <select v-model="product.category" required>
          <option disabled value="">Select category</option>
          <option>Electronics</option>
          <option>Clothing</option>
          <option>Food</option>
          <option>Other</option>
        </select>
      </div>

      <!-- Description -->
      <div class="form-group">
        <label>Description</label>
        <textarea
          v-model="product.description"
          placeholder="Enter description"
        ></textarea>
      </div>

      <!-- Submit -->
      <button @click="addProduct">Add Product</button>
  </div>
</template>
<script setup lang="ts">
import useProducts from '../composables/useProducts';

const { addProduct, product } = useProducts();
</script>