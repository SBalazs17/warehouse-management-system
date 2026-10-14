<script setup>
const emit = defineEmits(['filter-change'])

function onSubmit(data) {
    emit('filter-change', data.view_mode)
}
</script>

<template>
    <div class="bg-sky-700 rounded-xl text-white w-80 px-5 py-3 mx-auto mt-3">
        <FormKit
            type="form"
            :actions="false"
            @submit="onSubmit"
        >
            <FormKit
                type="select"
                name="view_mode"
                label="View mode"
                input-class="bg-white text-black h-[1.9rem] m-1"
                label-class="text-white"
                :options="[
                    'Tree',
                    'Table'
                ]"
            />

            <FormKit
                type="submit"
                label="Switch"
                :input-class="{ $reset: true, 'bg-[#D10000]':true, 'mx-auto': true, 'w-64': true, 'rounded-2xl': true }"
                outer-class="m-[0.45rem] text-white p-1 m-1"
            />
        </FormKit>
    </div>
</template>