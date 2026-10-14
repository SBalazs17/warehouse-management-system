<script setup>
defineProps({
    show: {
        type: Boolean,
        required: true
    },

    title: {
        type: String,
        default: 'Confirm deletion'
    },

    message: {
        type: String,
        default: 'Are you sure you want to delete this item?'
    }
})

const emit = defineEmits(['confirm', 'cancel'])
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
    >
        <div class="bg-white rounded-2xl p-6 w-96 shadow-xl">

            <h2 class="text-xl font-semibold mb-4">
                {{ title }}
            </h2>

            <p class="mb-6">
                {{ message }}
            </p>

            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    class="px-4 py-2 rounded-lg bg-gray-500 text-white"
                    @click="emit('cancel')"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="px-4 py-2 rounded-lg bg-red-600 text-white"
                    @click="emit('confirm')"
                >
                    Delete
                </button>
            </div>

        </div>
    </div>
</template>