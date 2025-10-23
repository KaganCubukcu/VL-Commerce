<template>
    <form @submit.prevent="submit" class="space-y-6">
        <!-- Basic Information -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                Basic Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div>
                    <label
                        for="name"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Product Name *
                    </label>
                    <input
                        type="text"
                        id="name"
                        v-model="form.name"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.name }"
                        required
                    />
                    <div v-if="errors.name" class="mt-1 text-sm text-red-600">
                        {{ errors.name }}
                    </div>
                </div>

                <!-- SKU -->
                <div>
                    <label
                        for="sku"
                        class="block text-sm font-medium text-gray-700"
                    >
                        SKU *
                    </label>
                    <input
                        type="text"
                        id="sku"
                        v-model="form.sku"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.sku }"
                        required
                    />
                    <div v-if="errors.sku" class="mt-1 text-sm text-red-600">
                        {{ errors.sku }}
                    </div>
                </div>

                <!-- Category -->
                <div>
                    <label
                        for="category_id"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Category *
                    </label>
                    <select
                        id="category_id"
                        v-model="form.category_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.category_id }"
                        required
                    >
                        <option value="">Select Category</option>
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="category.id"
                        >
                            {{ category.name }}
                        </option>
                    </select>
                    <div
                        v-if="errors.category_id"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.category_id }}
                    </div>
                </div>

                <!-- Brand -->
                <div>
                    <label
                        for="brand_id"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Brand
                    </label>
                    <select
                        id="brand_id"
                        v-model="form.brand_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.brand_id }"
                    >
                        <option value="">Select Brand</option>
                        <option
                            v-for="brand in brands"
                            :key="brand.id"
                            :value="brand.id"
                        >
                            {{ brand.name }}
                        </option>
                    </select>
                    <div
                        v-if="errors.brand_id"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.brand_id }}
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mt-6">
                <label
                    for="description"
                    class="block text-sm font-medium text-gray-700"
                >
                    Description
                </label>
                <textarea
                    id="description"
                    v-model="form.description"
                    rows="4"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    :class="{ 'border-red-300': errors.description }"
                ></textarea>
                <div
                    v-if="errors.description"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ errors.description }}
                </div>
            </div>

            <!-- Short Description -->
            <div class="mt-6">
                <label
                    for="short_description"
                    class="block text-sm font-medium text-gray-700"
                >
                    Short Description
                </label>
                <textarea
                    id="short_description"
                    v-model="form.short_description"
                    rows="2"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    :class="{ 'border-red-300': errors.short_description }"
                ></textarea>
                <div
                    v-if="errors.short_description"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ errors.short_description }}
                </div>
            </div>
        </div>

        <!-- Pricing & Stock -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                Price and Stock
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Price -->
                <div>
                    <label
                        for="price"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Price *
                    </label>
                    <input
                        type="number"
                        id="price"
                        v-model="form.price"
                        step="0.01"
                        min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.price }"
                        required
                    />
                    <div v-if="errors.price" class="mt-1 text-sm text-red-600">
                        {{ errors.price }}
                    </div>
                </div>

                <!-- Discount Price -->
                <div>
                    <label
                        for="discount_price"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Discounted Price
                    </label>
                    <input
                        type="number"
                        id="discount_price"
                        v-model="form.discount_price"
                        step="0.01"
                        min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.discount_price }"
                    />
                    <div
                        v-if="errors.discount_price"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.discount_price }}
                    </div>
                </div>

                <!-- Stock -->
                <div>
                    <label
                        for="stock"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Stock *
                    </label>
                    <input
                        type="number"
                        id="stock"
                        v-model="form.stock"
                        min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.stock }"
                        required
                    />
                    <div v-if="errors.stock" class="mt-1 text-sm text-red-600">
                        {{ errors.stock }}
                    </div>
                </div>

                <!-- Min Stock -->
                <div>
                    <label
                        for="min_stock"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Minimum Stock
                    </label>
                    <input
                        type="number"
                        id="min_stock"
                        v-model="form.min_stock"
                        min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.min_stock }"
                    />
                    <div
                        v-if="errors.min_stock"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.min_stock }}
                    </div>
                </div>

                <!-- Max Stock -->
                <div>
                    <label
                        for="max_stock"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Maximum Stock
                    </label>
                    <input
                        type="number"
                        id="max_stock"
                        v-model="form.max_stock"
                        min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.max_stock }"
                    />
                    <div
                        v-if="errors.max_stock"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.max_stock }}
                    </div>
                </div>

                <!-- Sort Order -->
                <div>
                    <label
                        for="sort_order"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Sort Order
                    </label>
                    <input
                        type="number"
                        id="sort_order"
                        v-model="form.sort_order"
                        min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.sort_order }"
                    />
                    <div
                        v-if="errors.sort_order"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.sort_order }}
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO & Settings -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                SEO & Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Meta Title -->
                <div>
                    <label
                        for="meta_title"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Meta Title
                    </label>
                    <input
                        type="text"
                        id="meta_title"
                        v-model="form.meta_title"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.meta_title }"
                    />
                    <div
                        v-if="errors.meta_title"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.meta_title }}
                    </div>
                </div>

                <!-- Meta Description -->
                <div>
                    <label
                        for="meta_description"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Meta Description
                    </label>
                    <textarea
                        id="meta_description"
                        v-model="form.meta_description"
                        rows="3"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{ 'border-red-300': errors.meta_description }"
                    ></textarea>
                    <div
                        v-if="errors.meta_description"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ errors.meta_description }}
                    </div>
                </div>
            </div>

            <!-- Checkboxes -->
            <div class="mt-6 space-y-4">
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="is_active"
                        v-model="form.is_active"
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                    />
                    <label
                        for="is_active"
                        class="ml-2 block text-sm text-gray-900"
                    >
                        Active
                    </label>
                </div>

                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="is_featured"
                        v-model="form.is_featured"
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                    />
                    <label
                        for="is_featured"
                        class="ml-2 block text-sm text-gray-900"
                    >
                        Featured
                    </label>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
            <Link
                :href="route('admin.products.index')"
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded"
            >
                Cancel
            </Link>
            <button
                type="submit"
                :disabled="processing"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
            >
                {{ processing ? "Saving..." : "Save" }}
            </button>
        </div>
    </form>
</template>

<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { computed } from "vue";

const props = defineProps({
    categories: Array,
    brands: Array,
    product: {
        type: Object,
        default: null,
    },
    errors: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(["submit"]);

const form = useForm({
    name: props.product?.name || "",
    slug: props.product?.slug || "",
    description: props.product?.description || "",
    short_description: props.product?.short_description || "",
    price: props.product?.price || "",
    discount_price: props.product?.discount_price || "",
    stock: props.product?.stock || "",
    sku: props.product?.sku || "",
    meta_title: props.product?.meta_title || "",
    meta_description: props.product?.meta_description || "",
    is_active: props.product?.is_active ?? true,
    is_featured: props.product?.is_featured ?? false,
    sort_order: props.product?.sort_order || 0,
    category_id: props.product?.category_id || "",
    brand_id: props.product?.brand_id || "",
    min_stock: props.product?.min_stock || "",
    max_stock: props.product?.max_stock || "",
    images: props.product?.images || [],
});

const processing = computed(() => form.processing);

function submit() {
    emit("submit", form);
}
</script>

START DAY DONE ProductController -> Pomodoro kalan zaman 17:00 dakika - pomodoro
1 DONE Routes+Index -> Pomodoro kalan zaman 11:00 dakika - pomodoro 1 BREAK ->
Yerel saat 09:50 DONE ProductList -> Pomodoro kalan zaman 16:20 dakika -
pomodoro 2 BREAK -> Yerel saat 10:21
