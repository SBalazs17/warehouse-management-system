import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import ProductsTable from '@/components/products/ProductsTable.vue'

const mockRoute = {
    name: 'products.index',
}

vi.mock('vue-router', () => ({
    useRoute: () => mockRoute,
}))

describe('ProductsTable', () => {
    const product = {
        id: 1,
        sku: '12345678',
        ean: '1234567890123',
        name: 'Teszt termék',
        description: 'Teszt termék leírása',
        unit_price: '1500.00',
        unit: 'db',
        min_stock: 10,
        is_active: true,
        category: {
            id: 5,
            name: 'Teszt kategória',
        },
    }

    const inventories = [
        {
            id: 100,
            quantity: 50,
            warehouse: {
                id: 1,
                name: 'Central Warehouse',
            },
            location: {
                id: 10,
                code: 'A-01',
            },
        },
        {
            id: 101,
            quantity: 25,
            warehouse: {
                id: 2,
                name: 'North Depot',
            },
            location: {
                id: 20,
                code: 'B-02',
            },
        },
    ]

    let deleteProduct

    beforeEach(() => {
        deleteProduct = vi.fn()
        mockRoute.name = 'products.index'
    })

    function mountComponent(props = {}) {
        return mount(ProductsTable, {
            props: {
                ...product,
                inventories,
                user1: true,
                user2: true,
                deleteProduct,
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

    it('renders product data', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('12345678')
        expect(wrapper.text()).toContain('1234567890123')
        expect(wrapper.text()).toContain('Teszt termék')
        expect(wrapper.text()).toContain('Teszt termék leírása')
        expect(wrapper.text()).toContain('1500.00')
        expect(wrapper.text()).toContain('db')
        expect(wrapper.text()).toContain('10')
    })

    it('renders euro symbol for unit price', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('1500.00 €')
    })

    it('renders category name', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Teszt kategória')
    })

    it('renders active status', () => {
        const wrapper = mountComponent({
            is_active: true,
        })

        expect(wrapper.text()).toContain('Active')
    })

    it('renders inactive status', () => {
        const wrapper = mountComponent({
            is_active: false,
        })

        expect(wrapper.text()).toContain('Inactive')
    })

    it('renders inventory quantity with unit', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('50 db')
        expect(wrapper.text()).toContain('25 db')
    })

    it('renders warehouse names from inventories', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('Central Warehouse')
        expect(wrapper.text()).toContain('North Depot')
    })

    it('renders location codes from inventories', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).toContain('A-01')
        expect(wrapper.text()).toContain('B-02')
    })

    it('renders one row for every inventory', () => {
        const wrapper = mountComponent()

        expect(wrapper.findAll('tbody tr')).toHaveLength(2)
    })

    it('renders product view link for user2', () => {
        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/products/1"]').exists()
        ).toBe(true)
    })

    it('does not render product view link when user2 is false', () => {
        const wrapper = mountComponent({
            user2: false,
        })

        expect(
            wrapper.find('a[href="/products/1"]').exists()
        ).toBe(false)
    })

    it('renders edit link for user2', () => {
        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/products/1/edit"]').exists()
        ).toBe(true)
    })

    it('does not render edit link on edit page', () => {
        mockRoute.name = 'products.edit'

        const wrapper = mountComponent({
            user2: true,
        })

        expect(
            wrapper.find('a[href="/products/1/edit"]').exists()
        ).toBe(false)
    })

    it('renders delete buttons for every inventory row', () => {
        const wrapper = mountComponent({
            user1: true,
        })

        expect(wrapper.findAll('button')).toHaveLength(2)
    })

    it('calls deleteProduct with product id', async () => {
        const wrapper = mountComponent({
            user1: true,
        })

        const buttons = wrapper.findAll('button')

        await buttons[0].trigger('click')

        expect(deleteProduct).toHaveBeenCalledTimes(1)
        expect(deleteProduct).toHaveBeenCalledWith(1)
    })

    it('does not render delete buttons when user1 is false', () => {
        const wrapper = mountComponent({
            user1: false,
        })

        expect(wrapper.findAll('button')).toHaveLength(0)
    })

    it('renders product without inventory', () => {
        const wrapper = mountComponent({
            inventories: [],
        })

        expect(wrapper.text()).toContain('Teszt termék')
        expect(wrapper.text()).toContain(
            'There is no such thing.'
        )
    })

    it('renders zero quantity when product has no inventory', () => {
        const wrapper = mountComponent({
            inventories: [],
        })

        expect(wrapper.text()).toContain('0 db')
    })

    it('renders category id when category name is missing', () => {
        const wrapper = mountComponent({
            category: {
                id: 99,
            },
            inventories: [],
        })

        expect(wrapper.text()).toContain('99')
    })
})