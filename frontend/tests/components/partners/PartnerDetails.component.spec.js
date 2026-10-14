import { mount } from '@vue/test-utils'
import { describe, it, expect } from 'vitest'
import PartnerForm from '@components/partners/PartnerForm.vue'
import { plugin, defaultConfig } from '@formkit/vue'

const mountWithFormKit = (component, options = {}) => {
    return mount(component, {
        global: {
            plugins: [[plugin, defaultConfig()]],
            stubs: { RouterLink: true }
        },
        ...options
    })
}

describe('PartnerForm.vue Component Test', () => {
    it('megjeleníti az Edit partner feliratot edit módban', () => {
        const wrapper = mountWithFormKit(PartnerForm, {
            props: { partner: { name: 'Teszt Kft' }, isEdit: true, userRole: 'admin' }
        })
        expect(wrapper.find('h2').text()).toContain('Edit partner')
    })

    it('vissza gombra kattintva meghívja a router back funkcióját', async () => {
        const wrapper = mountWithFormKit(PartnerForm, {
            props: { partner: {}, isEdit: false, userRole: 'admin' },
            global: {
                plugins: [[plugin, defaultConfig()]],
                mocks: { $router: { back: vi.fn() } }
            }
        })
        await wrapper.find('button[title="Back"]').trigger('click')
        expect(wrapper.vm.$router.back).toHaveBeenCalled()
    })
}), a fáj neve: PartnerForm.component.spec.js és a elhelyzése: tests / components /
    PartnerDetails.component.spec.js: import { mount } from '@vue/test-utils'
import { describe, it, expect, vi } from 'vitest'
import PartnerDetails from '@components/partners/PartnerDetails.vue'
import { createTestingPinia } from '@pinia/testing'
import { usePartnerStore } from '@stores/PartnerStore.mjs'

describe('PartnerDetails.vue Component Test', () => {
    const mockPartner = { id: 1, name: 'Alfa Kft', contact_person: 'John', type: 'customer', is_active: true }

    it('megjeleníti a partner részletes szöveges adatait', () => {
        const wrapper = mount(PartnerDetails, {
            global: { plugins: [createTestingPinia()], stubs: { RouterLink: true } },
            props: { partner: mockPartner }
        })
        expect(wrapper.text()).toContain('Alfa Kft')
        expect(wrapper.text()).toContain('Customer')
        expect(wrapper.text()).toContain('Active')
    })

    it('a törlés gombra kattintva elindítja a store törlési folyamatát', async () => {
        const pinia = createTestingPinia({ stubActions: false })
        const store = usePartnerStore()
        vi.spyOn(store, 'deletePartner').mockImplementation(() => Promise.resolve())

        const wrapper = mount(PartnerDetails, {
            global: { plugins: [pinia], stubs: { RouterLink: true }, mocks: { $router: { push: vi.fn() } } },
            props: { partner: mockPartner }
        })

        await wrapper.find('button[title="Delete"]').trigger('click')
        expect(store.deletePartner).toHaveBeenCalledWith(mockPartner)
    })
})
import { mount } from '@vue/test-utils'
import { describe, it, expect, vi } from 'vitest'
import PartnerDetails from '@components/partners/PartnerDetails.vue'
import { createTestingPinia } from '@pinia/testing'
import { usePartnerStore } from '@stores/PartnerStore.mjs'

describe('PartnerDetails.vue Component Test', () => {
    const mockPartner = { id: 1, name: 'Alfa Kft', contact_person: 'John', type: 'customer', is_active: true }

    it('megjeleníti a partner részletes szöveges adatait', () => {
        const wrapper = mount(PartnerDetails, {
            global: { plugins: [createTestingPinia()], stubs: { RouterLink: true } },
            props: { partner: mockPartner }
        })
        expect(wrapper.text()).toContain('Alfa Kft')
        expect(wrapper.text()).toContain('Customer')
        expect(wrapper.text()).toContain('Active')
    })

    it('a törlés gombra kattintva elindítja a store törlési folyamatát', async () => {
        const pinia = createTestingPinia({ stubActions: false })
        const store = usePartnerStore()
        vi.spyOn(store, 'deletePartner').mockImplementation(() => Promise.resolve())

        const wrapper = mount(PartnerDetails, {
            global: { plugins: [pinia], stubs: { RouterLink: true }, mocks: { $router: { push: vi.fn() } } },
            props: { partner: mockPartner }
        })

        await wrapper.find('button[title="Delete"]').trigger('click')
        expect(store.deletePartner).toHaveBeenCalledWith(mockPartner)
    })
})