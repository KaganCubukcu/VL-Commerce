<template>
    <div>
        <h1>Products</h1>
        <div v-if="products.data.length === 0">No products</div>
        <div
            v-else
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"
        >
            <div v-for="p in products.data" :key="p.id">
                <h3>
                    <Link :href="route('products.show', p.slug)">{{
                        p.name
                    }}</Link>
                </h3>
                <div>{{ p.price }}</div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
const props = defineProps({ products: Object });
</script>
