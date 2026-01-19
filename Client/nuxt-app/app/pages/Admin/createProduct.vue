<template>
  <div class="add-product">
    <div class="max-w-2xl mx-auto p-6">
       <div class="grid grid-cols-2">
         <h1 class="text-2xl font-bold mb-6">Create Product</h1>
        <div class="actions">
           <NuxtLink
              to="/Admin/"
              class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition-colors mb-4 inline-block"
            >
              Back to Home
            </NuxtLink>
        </div>
       </div>
        <!-- Product Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Product Name
          </label>
          <input
            id="name"
            v-model="product.name"
            type="text"
            placeholder="Enter product name"
            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          />
        </div>

        <!-- Description -->
        <div>
          <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
            Description
          </label>
          <textarea
            id="description"
            v-model="product.description"
            placeholder="Enter product description"
            rows="4"
            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          ></textarea>
        </div>

        <!-- Quantity & Price Row -->
        <div class="grid grid-cols-2 gap-4">
          <!-- Quantity -->
          <div>
            <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">
              Quantity
            </label>
            <input
              id="quantity"
              v-model.number="product.quantity"
              type="number"
              placeholder="0"
              min="0"
              class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            />
          </div>

          <!-- Price -->
          <div>
            <label for="price" class="block text-sm font-medium text-slate-700 mb-1">
              Price
            </label>
            <input
              id="price"
              v-model.number="product.price"
              type="number"
              placeholder="0.00"
              min="0"
              step="0.01"
              class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            />
          </div>
        </div>

        <!-- Submit Button -->
        <button
          @click="productID ? updateProduct(productID) : createProduct()"
          class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold mt-2 py-2 rounded-lg transition-colors"
        >
          {{ productID ? 'Update Product' : 'Create Product' }}
        </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive } from 'vue'
import axios from 'axios'

const route = useRoute()
const productID = ref(+route.query.id)

const product = reactive({
  name: '',
  description: '',
  quantity: 0,
  price: 0
})


async function createProduct(){
  try {
    const response = await axios.post('http://localhost:8000/api/addProduct', {product})
     navigateTo('/Admin/products')
    notify({
      type: 'success',
      title: 'Product Created',
      text: 'The product has been created successfully.'
    })
  } catch (error) {
    notify({
      type: 'error',
      title: 'Error',
      text: 'There was an error creating the product.'
    })
  }
}

async function fetchProduct(id:number)
{
  await axios.get('http://localhost:8000/api/getProduct/'+id).then((response)=>{
    const data = response.data
    product.name = data.name
    product.description = data.description
    product.quantity = data.quantity
    product.price = data.price
  })
}

async function updateProduct(id: number){
  product.id= id
  await axios.put('http://localhost:8000/api/updateProduct/'+id, {product})
  navigateTo('/Admin/products')
}

if(productID.value){
  await fetchProduct(productID.value)
}
</script>

<style scoped>
.add-product {
  padding: 2rem;
  background-color: #f8fafc;
  min-height: 100vh;
}
</style>