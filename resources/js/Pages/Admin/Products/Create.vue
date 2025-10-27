<template>
    <div>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Create Product</h1>
            <p class="mt-1 text-sm text-gray-600">
                Create a new product by filling out the form below.
            </p>
        </div>

        <ProductForm
            :categories="categories"
            :brands="brands"
            :errors="errors"
            @submit="handleSubmit"
        />
    </div>
</template>

<script setup>
import ProductForm from "@/Components/ProductForm.vue";
import { router } from "@inertiajs/vue3";

const props = defineProps({
    categories: Array,
    brands: Array,
    errors: {
        type: Object,
        default: () => ({}),
    },
});

function handleSubmit(form) {
    form.post(route("admin.products.store"), {
        onSuccess: () => {
            router.visit(route("admin.products.index"));
        },
        onError: (errors) => {
            console.error("Form validation errors:", errors);
        },
    });
}
</script>
