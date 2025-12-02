<!-- CoreJs version of the add order button from pos.php -->

<div x-data="{ cart: [], quantity: 1 }">
    <input type="number" x-model="quantity" min="1" class="form-control" style="width:80px;">
    <button type="button" @click="cart.push({ itemId: 123, name: 'Burger', price: 150, qty: quantity }); console.log(cart);">
        Add to Order
    </button>
</div>

<!-- AlpineJs version of the add order button from pos.php -->

<div x-data="{ cart: [], quantity: 1 }">
    <input type="number" x-model="quantity" min="1" class="form-control" style="width:80px;">
    <button type="button" @click="cart.push({ itemId: 123, name: 'Burger', price: 150, qty: quantity }); console.log(cart);">
        Add to Order
    </button>

    <!-- Display the cart dynamically -->
    <ul class="mt-2">
        <template x-for="item in cart" :key="item.itemId">
            <li x-text="item.qty + ' x ' + item.name + ' (PHP ' + item.price + ')'"></li>
        </template>
    </ul>
</div>
