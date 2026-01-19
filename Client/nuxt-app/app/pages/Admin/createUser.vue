<template>
  <div class="user-form">
    <h1 class="text-2xl font-bold mb-4">Create User</h1>
    <div class="mb-4">
      <label class="block text-gray-700">Name:</label>
      <input
        v-model="user.name"
        type="text"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block text-gray-700">Email:</label>
      <input
        v-model="user.email"
        type="email"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block text-gray-700">Password:</label>
      <input
        v-model="user.password"
        type="password"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <button
      @click="userID ? updateProduct(userID) : createUser()"
      class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
    >
      Create User
    </button>
  </div>
</template>
<script setup lang="ts">
import axios from 'axios'

const user = reactive({})
const route = useRoute()
const userID = ref(+route.query.id)

async function createUser(){
  try {
    const response = await axios.post('http://localhost:8000/api/addUser', {user})
     navigateTo('/Admin/users')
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
  await axios.get('http://localhost:8000/api/getUser/'+id).then((response)=>{
    const data = response.data
    user.name = data.name
    user.email = data.email
    user.password = data.password
  })
}

async function updateProduct(id: number){
  user.id= id
  await axios.put('http://localhost:8000/api/updateUser/'+id, {user})
  navigateTo('/Admin/users')
}

if(userID.value){
  await fetchProduct(userID.value)
}
</script>