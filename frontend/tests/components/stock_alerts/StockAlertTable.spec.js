import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import StockAlertTable from '@/components/stock_alerts/StockAlertTable.vue'

const mockRoute = {
    name: 'stock_alerts.index',
}

vi.mock('vue-router', () => ({
    useRoute: () => mockRoute,
}))

describe('StockAlertTable', () => {
    const stockAlerts = [
        {
            id: 1,
            name: 'Alacsony készlet',
            message: 'A termék készlete a minimum szint alá csökkent.',
            is_resolved: false,
            product: {
                id: 10,
                name: 'Teszt termék',
            },
            warehouse: {
                id: 2,
                name: 'Central Warehouse',
            },
        },
        {
            id: 2,
            name: 'Második riasztás',
            message: 'Teszt üzenet',
            is_resolved: true,
            product: {
                id: 20,
                name: 'Második termék',
            },
            warehouse: {
                id: 3,
                name: 'North Depot',
            },
        },
    ]

    let deleteStockAler

    beforeEach(() => {
        deleteStockAler = vi.fn()
        mockRoute.name = 'stock_alerts.index'
    })

    function mountComponent(props = {}) {
        return mount(StockAlertTable, {
            props: {
                stockAlerts,
                user1: true,
                user2: true,
                deleteStockAler,
                ...props,
            },
            global: {
                stubs: {
                    RouterLink: {
                        props: ['to'],
                        template: '<a :href="typeof to === \'string\' ? to : \'#\'"><slot /></a>',
                    },
                },
            },
        })
    }

    it('renders all stock alerts', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Alacsony készlet')
        expect(wrapper.text()).toContain('Második riasztás')
    })

    it('renders stock alert messages', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain(
            'A termék készlete a minimum szint alá csökkent.'
        )

        expect(wrapper.text()).toContain('Teszt üzenet')
    })

    it('renders unresolved status', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Unresolved')
    })

    it('renders resolved status', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Resolved')
    })

    it('renders product names', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Teszt termék')
        expect(wrapper.text()).toContain('Második termék')
    })

    it('renders warehouse names', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Central Warehouse')
        expect(wrapper.text()).toContain('North Depot')
    })

    it('renders view links', () => {
        const wrapper = mountComponent()

        expect(
            wrapper.find('a[href="/stock_alerts/1"]').exists()
        ).toBe(true)

        expect(
            wrapper.find('a[href="/stock_alerts/2"]').exists()
        ).toBe(true)
    })

    it('renders edit links for user2', () => {
        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/stock_alerts/1/edit"]').exists()
        ).toBe(true)

        expect(
            wrapper.find('a[href="/stock_alerts/2/edit"]').exists()
        ).toBe(true)
    })

    it('does not render edit links when user2 is false', () => {
        const wrapper = mountComponent({
            user2: false,
        })

        expect(
            wrapper.find('a[href="/stock_alerts/1/edit"]').exists()
        ).toBe(false)
    })

    it('renders delete buttons for user1', () => {
        const wrapper = mountComponent({
            user1: true,
        })

        expect(wrapper.findAll('button')).toHaveLength(2)
    })

    it('calls deleteStockAler with the whole stock alert object', async () => {
        const wrapper = mountComponent({
            user1: true,
        })

        const buttons = wrapper.findAll('button')

        await buttons[0].trigger('click')

        expect(deleteStockAler).toHaveBeenCalledTimes(1)
        expect(deleteStockAler).toHaveBeenCalledWith(stockAlerts[0])
    })

    it('does not render delete buttons when user1 is false', () => {
        const wrapper = mountComponent({
            user1: false,
        })

        expect(wrapper.findAll('button')).toHaveLength(0)
    })

    it('renders back link outside index page', () => {
        mockRoute.name = 'stock_alerts.show'

        const wrapper = mountComponent()

        expect(
            wrapper.find('a[href="#"]').exists()
        ).toBe(true)
    })

    it('does not render back link on index page', () => {
        mockRoute.name = 'stock_alerts.index'

        const wrapper = mountComponent()

        expect(
            wrapper.find('a[href="#"]').exists()
        ).toBe(false)
    })

    it('renders empty table when stockAlerts is empty', () => {
        const wrapper = mountComponent({
            stockAlerts: [],
        })

        expect(wrapper.findAll('tbody tr')).toHaveLength(0)
    })
})