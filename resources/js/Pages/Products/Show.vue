<template>
    <div>
        <h1>{{ product.data.name }}</h1>
        <div>{{ product.data.description }}</div>
        <div>{{ product.data.price }}</div>
    </div>
</template>

<script setup>
const props = defineProps({ product: Object });
</script>
