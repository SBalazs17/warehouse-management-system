<script setup>
import { useErrorStore } from "@stores/ErrorStore.mjs";

import { AlertCircleIcon, CheckCircle2Icon, PopcornIcon } from '@lucide/vue'
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from '@/components/ui/alert'
const errorStore = useErrorStore();

</script>
<template>
    <div v-if="errorStore.message" class="w-[20%] mt-5 m-auto text-center">
        <Alert class="bg-red-100" variant="destructive">
            <AlertCircleIcon class="text-center"/>
            <AlertTitle class="font-bold">{{ errorStore.message }}</AlertTitle>
        </Alert>
    </div>
</template>