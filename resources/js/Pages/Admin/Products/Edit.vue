<template>
    <div>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Product</h1>
            <p class="mt-1 text-sm text-gray-600">
                Update the product information by modifying the form below.
            </p>
        </div>

        <EditForm
            :product="product"
            :categories="categories"
            :brands="brands"
            :errors="errors"
            @submit="handleSubmit"
        />
    </div>
</template>

<script setup>
import EditForm from "@/Components/EditForm.vue";
import { router } from "@inertiajs/vue3";

const props = defineProps({
    product: Object,
    categories: Array,
    brands: Array,
    errors: {
        type: Object,
        default: () => ({}),
    },
});

function handleSubmit(form) {
    form.put(route("admin.products.update", props.product.data.id), {
        onSuccess: () => {
            router.visit(route("admin.products.index"));
        },
        onError: (errors) => {
            console.error("Form validation errors:", errors);
        },
    });
}
</script>
