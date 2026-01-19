<template>
    <div class="cart-list">
        <div class="grid grid-cols-2">
            <h2 class="text-2xl font-bold mb-4">Admin Cart List</h2>
            <div>
                <NuxtLink
                    to="/Admin/createProduct"
                    class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors float-right"
                >
                    Add New Product
                </NuxtLink>
            </div>
        </div>
        <div v-if="products.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div 
                class="border-1 border-slate-200 rounded-lg p-4 flex flex-col justify-center items-center hover:shadow-md transition-shadow"
                v-for="(item, index) in products" 
                :key="index"
            >
                <h3 class="font-semibold text-lg mb-2">{{ item.name }}</h3>
                <p class="text-slate-600 text-sm mb-2">{{ item.description }}</p>
                <p class="text-lg font-bold text-slate-900">${{ item.price }}</p>
                <p class="text-slate-500 text-xs mt-2">Qty: {{ item.quantity }}</p>
                 <div class="actions">
                    <button class="bg-green-500 text-white px-3 py-1 mx-2 mt-2 rounded hover:bg-green-600 transition-colors mb-2">
                        Edit
                    </button>
                    <button @click="deleteProduct(item.id,index)" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition-colors">
                        Delete
                    </button>
                 </div>
            </div>
        </div>
        <div v-else class="flex items-center justify-center py-12">
            <p class="text-gray-400 text-lg">No Products Available</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { reactive } from 'vue'
import axios from 'axios'

const products = reactive([])

async function getProducts()
{
    const {data: _products} = await axios.get('http://localhost:8000/api/getProducts')

    products.splice(0, products.length)
    _products.forEach((product: any) => {
        products.push(product)
    });
}

async function deleteProduct(id: number, index: number) {
  await axios.delete(`http://localhost:8000/api/deleteProduct/${id}`)
  products.splice(index, 1)
}

await getProducts()
</script>

<style scoped>
.cart-list {
    padding: 1rem;
}

.border-1 {
    border-width: 1px;
}
</style>