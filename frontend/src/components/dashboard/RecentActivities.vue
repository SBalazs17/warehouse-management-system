<script setup>
defineProps({
    activities: Array
})

const actionColors = {
    created: 'bg-green-500',
    updated: 'bg-amber-500',
    deleted: 'bg-red-500',
    status_updated: 'bg-sky-500',
}

const actionLabels = {
    created: 'Created',
    updated: 'Updated',
    deleted: 'Deleted',
    status_updated: 'Status changed',
}

function formatDate(date) {
    if (!date) return '–'
    return new Date(date).toLocaleString('hu-HU', {
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    })
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Recent activity</h2>
        </div>

        <div class="p-4">
            <div class="relative">

                <div class="absolute left-[5px] top-1 bottom-1 w-px bg-slate-200"></div>

                <div v-for="activity in activities" :key="activity.id" class="relative flex gap-3 pb-5 last:pb-0">

                    <span class="w-2.5 h-2.5 rounded-full shrink-0 mt-1 z-10"
                        :class="actionColors[activity.action] ?? 'bg-slate-400'">
                    </span>

                    <div class="min-w-0">
                        <p class="text-sm text-slate-800">
                            {{ activity.description ?? 'No description' }}
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            <span class="font-medium">{{ actionLabels[activity.action] ?? activity.action }}</span>
                            · {{ activity.user?.name ?? 'System' }}
                            · {{ formatDate(activity.created_at) }}
                        </p>
                    </div>

                </div>

                <p v-if="!activities?.length" class="text-center text-slate-400 text-sm py-6">
                    No recent activity.
                </p>
            </div>
        </div>
    </div>
</template>