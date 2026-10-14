import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import StockAlertCard from '@/components/stock_alerts/StockAlertCard.vue'

const mockRoute = {
    name: 'stock_alerts.show',
}

vi.mock('vue-router', () => ({
    useRoute: () => mockRoute,
}))

describe('StockAlertCard', () => {
    let deleteStockAler

    const stockAlert = {
        id: 1,
        name: 'There are not enough machines.',
        message: 'Machine stock is below the minimum level.',
        is_resolved: false,
        product: {
            id: 10,
            name: 'Barracuda Gamer PC',
        },
        warehouse: {
            id: 1,
            name: 'Central Warehouse',
        },
    }

    beforeEach(() => {
        mockRoute.name = 'stock_alerts.show'
        deleteStockAler = vi.fn()
    })

    function factory(props = {}) {
        return mount(StockAlertCard, {
            props: {
                id: stockAlert.id,
                name: stockAlert.name,
                message: stockAlert.message,
                is_resolved: stockAlert.is_resolved,
                product: stockAlert.product,
                warehouse: stockAlert.warehouse,
                deleteStockAler,
                stockAlertId: stockAlert.id,
                user1: null,
                user2: null,
                ...props,
            },
            global: {
                stubs: {
                    RouterLink: {
                        props: ['to'],
                        template: `
                            <a
                                :href="
                                    typeof to === 'string'
                                        ? to
                                        : '#'
                                "
                            >
                                <slot />
                            </a>
                        `,
                    },
                },
            },
        })
    }

    it('renders the stock alert name', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'There are not enough machines.'
        )
    })

    it('renders the stock alert message', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'Machine stock is below the minimum level.'
        )
    })

    it('renders unresolved status', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Unresolved')
    })

    it('renders resolved status', () => {
        const wrapper = factory({
            is_resolved: true,
        })

        expect(wrapper.text()).toContain('Resolved')
    })

    it('renders product name', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'Barracuda Gamer PC'
        )
    })

    it('renders warehouse name', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'Central Warehouse'
        )
    })

    it('renders delete button for user1', () => {
        const wrapper = factory({
            user1: {
                id: 10,
                role: 'admin',
            },
        })

        expect(
            wrapper.find('button[title="Delete"]').exists()
        ).toBe(true)
    })

    it('does not render delete button without user1', () => {
        const wrapper = factory({
            user1: null,
        })

        expect(
            wrapper.find('button[title="Delete"]').exists()
        ).toBe(false)
    })

    it('passes the alert id to deleteStockAler', async () => {
        const wrapper = factory({
            user1: {
                id: 10,
                role: 'admin',
            },
        })

        await wrapper
            .find('button[title="Delete"]')
            .trigger('click')

        expect(deleteStockAler).toHaveBeenCalledTimes(1)
        expect(deleteStockAler).toHaveBeenCalledWith(
            stockAlert.id
        )
    })

    it('renders edit link for user2', () => {
        mockRoute.name = 'stock_alerts.show'

        const wrapper = factory({
            user2: {
                id: 10,
                role: 'manager',
            },
        })

        expect(
            wrapper.find('a[title="Edit"]').exists()
        ).toBe(true)
    })

    it('does not render edit link without user2', () => {
        const wrapper = factory({
            user2: null,
        })

        expect(
            wrapper.find('a[title="Edit"]').exists()
        ).toBe(false)
    })

    it('hides edit link on edit page', () => {
        mockRoute.name = 'stock_alerts.edit'

        const wrapper = factory({
            user2: {
                id: 10,
                role: 'manager',
            },
        })

        expect(
            wrapper.find('a[title="Edit"]').exists()
        ).toBe(false)
    })

    it('hides view link on show page', () => {
        mockRoute.name = 'stock_alerts.show'

        const wrapper = factory()

        expect(
            wrapper.find('a[title="View"]').exists()
        ).toBe(false)
    })

    it('shows view link outside show page', () => {
        mockRoute.name = 'stock_alerts.edit'

        const wrapper = factory()

        expect(
            wrapper.find('a[title="View"]').exists()
        ).toBe(true)
    })
})