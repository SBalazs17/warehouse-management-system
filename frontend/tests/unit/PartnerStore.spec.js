import { setActivePinia, createPinia } from 'pinia'
import { describe, it, expect, beforeEach, vi } from 'vitest'
import { usePartnerStore } from '@stores/PartnerStore.mjs'
import { api } from '@utils/http.mjs'

vi.mock('@utils/http.mjs', () => ({
    api: {
        get: vi.fn(),
        delete: vi.fn()
    }
}))

describe('PartnerStore Unit Test (Pure Logic)', () => {
    beforeEach(() => {
        setActivePinia(createPinia())
        vi.clearAllMocks()
    })

    it('helyesen számolja ki és tárolja a paginációs adatokat az API válaszból', async () => {
        const store = usePartnerStore()

        api.get.mockResolvedValue({
            data: {
                data: [{ id: 1, name: 'Alfa Kft' }],
                meta: {
                    current_page: 2,
                    last_page: 5,
                    per_page: 20,
                    total: 100,
                    stats: { total_partners: 100, total_customers: 60, total_suppliers: 40 }
                }
            }
        })

        await store.getPartners({ page: 2 })

        expect(store.partners).toHaveLength(1)
        expect(store.pagination.current_page).toBe(2)
        expect(store.pagination.last_page).toBe(5)
        expect(store.stats.total_customers).toBe(60)
    })

    it('törlés előtt feldobja a megerősítő ablakot', async () => {
        const store = usePartnerStore()
        const confirmSpy = vi.spyOn(window, 'confirm').mockReturnValue(false) // Nem-re kattint a teszt

        await store.deletePartner({ id: 5, name: 'Teszt Kft' })

        expect(confirmSpy).toHaveBeenCalledWith('Are you sure you want to delete "Teszt Kft"?')
        expect(api.delete).not.toHaveBeenCalled() // Mivel Cancel-t nyomott, az API-t nem szabad hívni
    })
})