<template>
    <div class="cart-list">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <NuxtLink  class="border-1 border-slate-200 rounded-lg p-4 flex flex-col justify-center items-center"
                v-for="(item, index) in items" 
                :key="index"
                :to="`/Admin/${item.name.toLowerCase()}`">
                
                <h3 class="font-semibold text-lg mb-2">{{ item.name }}</h3>
                <p class="text-slate-600 text-sm mb-2">{{ item.description }}</p>
            </NuxtLink>
        </div>
    </div>
</template>

<script setup lang="ts">
import { reactive } from 'vue'

const items = reactive([
    {
        id: 1,
        name: 'Users',
        description: 'Manage users',
    },
    {
        id: 2,
        name: 'Products',
        description: 'Manage products',
    },
    {
        id: 3,
        name: 'Orders',
        description: 'Manage orders',
    }
])
</script>

<style scoped>
.cart-list {
    padding: 1rem;
}

.border-1 {
    border-width: 1px;
}
</style>