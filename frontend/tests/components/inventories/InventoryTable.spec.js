import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import InventoryTable from '@/components/inventories/InventoryTable.vue'

const mockRoute = {
    name: 'inventories.index',
}

vi.mock('vue-router', () => ({
    useRoute: () => mockRoute,
}))

describe('InventoryTable', () => {
    const inventory = {
        id: 1,
        quantity: 100,
        reserved_quantity: 20,
        product: {
            id: 10,
            name: 'Teszt termék',
        },
        warehouse: {
            id: 2,
            name: 'Central Warehouse',
        },
        location: {
            id: 5,
            code: 'A-01',
        },
    }

    let deleteInvetory

    beforeEach(() => {
        deleteInvetory = vi.fn()
        mockRoute.name = 'inventories.index'
    })

    function mountComponent(props = {}) {
        return mount(InventoryTable, {
            props: {
                id: inventory.id,
                quantity: inventory.quantity,
                reserved_quantity: inventory.reserved_quantity,
                product: inventory.product,
                warehouse: inventory.warehouse,
                location: inventory.location,
                user1: true,
                user2: true,
                deleteInvetory,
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

    it('renders inventory data', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('100')
        expect(wrapper.text()).toContain('20')
        expect(wrapper.text()).toContain('Teszt termék')
        expect(wrapper.text()).toContain('Central Warehouse')
        expect(wrapper.text()).toContain('A-01')
    })

    it('renders product name', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Teszt termék')
    })

    it('renders warehouse name', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Central Warehouse')
    })

    it('renders location code', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('A-01')
    })

    it('renders view link when user2 is true', () => {
        const wrapper = mountComponent({
            user2: true,
        })

        expect(wrapper.find('a[href="/inventories/1"]').exists()).toBe(true)
    })

    it('renders edit link when user2 is true and route is not edit', () => {
        mockRoute.name = 'inventories.index'

        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/inventories/1/edit"]').exists()
        ).toBe(true)
    })

    it('does not render edit link on edit page', () => {
        mockRoute.name = 'inventories.edit'

        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/inventories/1/edit"]').exists()
        ).toBe(false)
    })

    it('does not render view link on show page', () => {
        mockRoute.name = 'inventories.show'

        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/inventories/1"]').exists()
        ).toBe(false)
    })

    it('renders delete button for user1', () => {
        const wrapper = mountComponent({
            user1: true,
        })

        const deleteButton = wrapper.find('button')

        expect(deleteButton.exists()).toBe(true)
    })

    it('calls deleteInvetory with inventory id', async () => {
        const wrapper = mountComponent({
            user1: true,
        })

        await wrapper.find('button').trigger('click')

        expect(deleteInvetory).toHaveBeenCalledTimes(1)
        expect(deleteInvetory).toHaveBeenCalledWith(1)
    })

    it('does not render delete button when user1 is false', () => {
        const wrapper = mountComponent({
            user1: false,
        })

        expect(wrapper.find('button').exists()).toBe(false)
    })

    it('does not render edit or view links when user2 is false', () => {
        const wrapper = mountComponent({
            user2: false,
        })

        expect(
            wrapper.find('a[href="/inventories/1"]').exists()
        ).toBe(false)

        expect(
            wrapper.find('a[href="/inventories/1/edit"]').exists()
        ).toBe(false)
    })
})