<template>
    <div>
        <h1>Products</h1>
        <Link :href="route('admin.products.create')" class="btn btn-primary"
            >Create Product</Link
        >
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="p in products.data" :key="p.id">
                    <td>{{ p.name }}</td>
                    <td>{{ p.price }}</td>
                    <td>{{ p.stock }}</td>
                    <td>
                        <Link :href="route('admin.products.edit', p.id)"
                            >Edit</Link
                        >
                        <a href="#" @click.prevent="remove(p.id)">Delete</a>
                    </td>
                </tr>
            </tbody>
        </table>
        <pagination :links="products.links" />
    </div>
</template>

<script setup>
import { Link, router } from "@inertiajs/vue3";

const props = defineProps({ products: Object });

function remove(id) {
    if (!confirm("Delete product?")) return;
    router.delete(route("admin.products.destroy", id), {
        preserveState: true,
    });
}
</script>
