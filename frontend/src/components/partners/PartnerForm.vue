<script setup>
const { partner, isEdit } = defineProps({
    partner: Object,
    isEdit: Boolean
})

const phoneRegex = /^\+\d{2,3}(?:-\d{1,6}){2,4}$/
const taxRegex = /^(HU|ATU|DE|RO|SK)[0-9A-Z]{8,10}$/

</script>

<template>
    <FormKit type="form" :actions="false" :value="partner">
        <div class="border border-slate-200 rounded-md bg-white shadow-sm text-sm text-slate-700 overflow-hidden">

            <div class="bg-sky-700 px-4 py-2 flex items-center justify-between border-b border-sky-800 text-white">

                <h2 class="text-base font-semibold">
                    {{ isEdit ? 'Edit partner' : 'Create partner' }}
                </h2>

                <div class="flex items-center gap-1">

                    <button type="button" @click="$router.back()"
                        class="p-1.5 rounded text-white hover:text-sky-100 hover:bg-white/10 transition-colors"
                        title="Back">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </button>

                    <button type="submit"
                        class="p-1.5 rounded text-white hover:bg-green-600 transition-colors"
                        title="Save">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-3">
                <div class="mb-3">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        PARTNER INFORMATION
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1.5">
                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Partner name
                            </label>
                            <FormKit type="text" name="name" validation="required|maxlength:100" :validation-messages="{
                                required: 'A név megadása kötelező.',
                                maxlength: 'A név maximum 100 karakter lehet.'
                            }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Contact person
                            </label>
                            <FormKit type="text" name="contact_person" validation="required|maxlength:100"
                                :validation-messages="{
                                    required: 'A kapcsolattartó megadása kötelező.',
                                    maxlength: 'A kapcsolattartó maximum 100 karakter lehet.'
                                }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Type
                            </label>
                            <FormKit type="select" name="type" validation="required" :validation-messages="{
                                required: 'A típus kiválasztása kötelező.'
                            }" :options="[
                                { label: 'Customer', value: 'customer' },
                                { label: 'Supplier', value: 'supplier' }
                            ]" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Status
                            </label>
                            <FormKit type="select" name="is_active" :options="[
                                { label: 'Aktív', value: true },
                                { label: 'Inaktív', value: false }
                            ]" />
                        </div>

                    </div>
                </div>

                <hr class="border-slate-200 my-2.5" />

                <div class="mb-3">

                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        CONTACT & ADDRESS
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1.5">

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Email
                            </label>
                            <FormKit type="email" name="email" validation="required|email|maxlength:100"
                                :validation-messages="{
                                    required: 'Az email megadása kötelező.',
                                    email: 'Kérjük, érvényes email címet adj meg.',
                                    maxlength: 'Az email maximum 100 karakter lehet.'
                                }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Phone
                            </label>
                            <FormKit type="text" name="phone" :validation="[['required'], ['matches', phoneRegex]]"
                                :validation-messages="{
                                    required: 'Az telefonszám megadása kötelező.',
                                    matches: 'A telefonszám formátuma hibás (pl: +36-20-123-4567).'
                                }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Country
                            </label>
                            <FormKit type="text" name="country" validation="required|maxlength:50" :validation-messages="{
                                required: 'Az ország megadása kötelező.',
                                maxlength: 'Az ország maximum 50 karakter lehet.'
                            }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Post code
                            </label>
                            <FormKit type="text" name="postcode" validation="required|maxlength:10"
                                :validation-messages="{
                                    required: 'Az irányítószám megadása kötelező.',
                                    maxlength: 'Az irányítószám maximum 10 karakter lehet.'
                                }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                City
                            </label>
                            <FormKit type="text" name="city" validation="required|maxlength:60" :validation-messages="{
                                required: 'A város megadása kötelező.',
                                maxlength: 'A város maximum 60 karakter lehet.'
                            }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Street
                            </label>
                            <FormKit type="text" name="street" validation="required|maxlength:100" :validation-messages="{
                                required: 'A utca megadása kötelező.',
                                maxlength: 'Az utca maximum 100 karakter lehet.'
                            }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                House number
                            </label>
                            <FormKit type="text" name="house_number" validation="required|maxlength:20"
                                :validation-messages="{
                                    required: 'A házszám megadása kötelező.',
                                    maxlength: 'A házszám maximum 20 karakter lehet.'
                                }" />
                        </div>


                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">
                                Tax number
                            </label>
                            <p v-if="isEdit && userRole !== 'admin'"
                                class="h-[34px] flex items-center px-2 bg-slate-50 border border-slate-200 rounded font-medium text-slate-900">
                                {{ partner.tax_number || '–' }}
                            </p>
                            <FormKit v-else type="text" name="tax_number"
                                :validation="[['required'], ['matches', taxRegex]]" :validation-messages="{
                                    required: 'A adószám megadása kötelező.',
                                    matches: 'Az adószám formátuma érvénytelen (pl: HU12345678).'
                                }" />
                        </div>
                    </div>
                </div>

                <hr class="border-slate-200 my-2.5" />

                <div>
                    <label class="block text-xs text-slate-500 mb-0.5">
                        Notes
                    </label>
                    <FormKit type="textarea" name="notes" :validation="partner.is_active === false || partner.is_active === 'false'
                        ? 'required|maxlength:1000'
                        : 'maxlength:1000'
                        " :validation-messages="{
                            required: 'Ha a partner inaktív, a megjegyzés mezőben kötelező megadni az okát.',
                            maxlength: 'A megjegyzés maximum 1000 karakter lehet.'
                        }" />
                </div>
            </div>
        </div>
    </FormKit>
</template>