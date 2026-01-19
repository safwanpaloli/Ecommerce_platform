<template>
    <div class="cart-container">
        <h1>Shopping Cart</h1>
        
        <div v-if="carts.length === 0" class="empty-cart">
            <p>Your cart is empty</p>
        </div>
        
        <div v-else>
            <div class="cart-items">
                <div v-for="item in carts" :key="item.id" class="cart-item">
                    <img src="https://i.pravatar.cc/300" class="item-image">
                    <div class="item-details">
                        <!-- <h3>{{ item.product.price }}</h3> -->
                        <p class="price">${{ item.price }}</p>
                        <div class="quantity-control">
                            <button @click="decreaseQuantity(item.id)">-</button>
                            <span>{{ item.quantity }}</span>
                            <button @click="increaseQuantity(item.id)">+</button>
                        </div>
                    </div>
                    <div class="item-total">
                        <p>${{ (item.price * item.quantity) }}</p>
                        <button @click="removeItem(item.id)" class="remove-btn">Remove</button>
                    </div>
                </div>
            </div>
            
            <div class="cart-summary">
                <h2>Order Summary</h2>
                <p>Subtotal: ${{ subtotal }}</p>
                <h3>Total: ${{ total }}</h3>
                <button class="checkout-btn">Proceed to Checkout</button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import axios from 'axios'

interface CartItem {
    id: number
    name: string
    price: number
    quantity: number
}

const carts = reactive([])

async function getCart()
{
    const {data: _carts} = await axios.get('http://localhost:8000/api/getCartProducts')

    carts.splice(0, carts.length)
    _carts.forEach((item: any) => {
        carts.push(item)
    });
}

async function deleteCartItem(id: number, index: number) {
  await axios.delete(`http://localhost:8000/api/deleteCartProduct/${id}`)
  carts.splice(index, 1)
}

const subtotal = computed(() => 
    carts.reduce((sum, item) => sum + (item.price * item.quantity), 0)
)

async function increaseQuantity(cartId: number, quantity:number){
    await axios.put('http://localhost:8000/api/updateCartProduct', { cartId,quantity })
}


async function decreaseQuantity(cartId: number, quantity:number){
    await axios.put('http://localhost:8000/api/updateCartProduct', { cartId,quantity })
}
await getCart()
</script>

<style scoped>
.cart-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
}

.empty-cart {
    text-align: center;
    padding: 40px;
    color: #666;
}

.cart-items {
    margin-bottom: 30px;
}

.cart-item {
    display: flex;
    gap: 20px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 15px;
}

.item-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 4px;
}

.item-details {
    flex: 1;
}

.quantity-control {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-top: 10px;
}

.quantity-control button {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: white;
    cursor: pointer;
    border-radius: 4px;
}

.item-total {
    text-align: right;
}

.remove-btn {
    background: #ff4444;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 10px;
}

.cart-summary {
    background: #f5f5f5;
    padding: 20px;
    border-radius: 8px;
    text-align: right;
}

.checkout-btn {
    background: #4CAF50;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 15px;
    font-size: 16px;
}
</style>