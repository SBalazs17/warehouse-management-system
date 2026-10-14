import { mount } from '@vue/test-utils'
import { describe, it, expect, beforeEach } from 'vitest'
import PartnerTable from '@components/partners/PartnerTable.vue'
import { createTestingPinia } from '@pinia/testing'
import { useAuthStore } from '@stores/AuthStore.mjs'

describe('PartnerTable.vue Component Test (UI & DOM)', () => {
    let pinia
    const mockPartners = [
        { id: 1, name: 'Alfa Kft', type: 'customer', email: 'alfa@test.com', is_active: true }
    ]

    beforeEach(() => {
        pinia = createTestingPinia({ stubActions: false })
    })

    it('kibocsátja a sort eseményt a megfelelő paraméterekkel, ha a névre kattintanak', async () => {
        const wrapper = mount(PartnerTable, {
            global: { plugins: [pinia], stubs: { RouterLink: true } },
            props: { partners: mockPartners, sortField: 'name', sortOrder: 'asc' }
        })

        const nameHeader = wrapper.find('th')
        await nameHeader.trigger('click')

        expect(wrapper.emitted().sort).toBeTruthy()
        expect(wrapper.emitted().sort[0][0]).toEqual({ sort_by: 'name', sort: 'desc' })
    })

    it('elrejti a törlés gombot, ha a bejelentkezett felhasználó manager szerepkörű', () => {
        const authStore = useAuthStore()
        authStore.user = { role: 'manager' } // Csak manager, nem admin

        const wrapper = mount(PartnerTable, {
            global: { plugins: [pinia], stubs: { RouterLink: true } },
            props: { partners: mockPartners }
        })

        const deleteButton = wrapper.find('button[title="Delete"]')
        expect(deleteButton.exists()).toBe(false)
    })

    it('megjeleníti a törlés gombot, ha a bejelentkezett felhasználó admin', () => {
        const authStore = useAuthStore()
        authStore.user = { role: 'admin' }

        const wrapper = mount(PartnerTable, {
            global: { plugins: [pinia], stubs: { RouterLink: true } },
            props: { partners: mockPartners }
        })

        const deleteButton = wrapper.find('button[title="Delete"]')
        expect(deleteButton.exists()).toBe(true)
    })
})