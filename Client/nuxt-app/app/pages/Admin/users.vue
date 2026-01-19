<template>
  <div class="cart-list">
        <div class="grid grid-cols-2">
            <h2 class="text-2xl font-bold mb-4">User List</h2>
            <div>
                <NuxtLink
                    to="/Admin/createUser"
                    class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors float-right"
                >
                    Add User
                </NuxtLink>
            </div>
        </div>
    <div v-if="users.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <NuxtLink
        class="border-1 border-slate-200 rounded-lg p-4 flex flex-col justify-center items-center"
        v-for="(item, index) in users"
        :key="index"
        :to="`/Admin/${item.name.toLowerCase()}`"
      >
        <h3 class="font-semibold text-lg mb-2">{{ item.name }}</h3>
        <p class="text-slate-600 text-sm mb-2">{{ item.email }}</p>
      </NuxtLink>
    </div>
    <div v-else>
      <div class="flex items-center justify-center py-12">
        <p class="text-gray-400 text-lg">No Users Available</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive } from "vue";
import axios from 'axios'

const users = reactive([])

async function getUsers()
{
    const {data: _users} = await axios.get('http://localhost:8000/api/getUsers')
    users.splice(0, users.length)
    _users.forEach((user: any) => {
        users.push(user)
    });
}

async function deleteUser(id: number, index: number) {
  await axios.delete(`http://localhost:8000/api/deleteUser/${id}`)
  users.splice(index, 1)
}
await getUsers()
</script>

<style scoped>
.cart-list {
  padding: 1rem;
}

.border-1 {
  border-width: 1px;
}
</style>