import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import CategoryTable from '@/components/categories/CategoryTable.vue'

const mockRoute = {
    name: 'categories.index',
}

vi.mock('vue-router', () => ({
    useRoute: () => mockRoute,
}))

describe('CategoryTable', () => {
    let deleteCategory

    const categories = [
        {
            id: 1,
            name: 'Elektronika',
            description: 'Elektronikai termékek',
            parent: null,
            creates: {
                id: 10,
                name: 'Admin User',
            },
        },
        {
            id: 2,
            name: 'Laptopok',
            description: 'Laptop kategória',
            parent: {
                id: 1,
                name: 'Elektronika',
            },
            creates: {
                id: 10,
                name: 'Admin User',
            },
        },
    ]

    beforeEach(() => {
        mockRoute.name = 'categories.index'
        deleteCategory = vi.fn()
    })

    function factory(props = {}) {
        return mount(CategoryTable, {
            props: {
                categories,
                user1: null,
                user2: null,
                deleteCategory,
                ...props,
            },
            global: {
                stubs: {
                    RouterLink: {
                        props: ['to'],
                        template: `
                            <a :href="typeof to === 'string' ? to : '#'">
                                <slot />
                            </a>
                        `,
                    },
                },
            },
        })
    }

    it('renders category names', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Elektronika')
        expect(wrapper.text()).toContain('Laptopok')
    })

    it('renders category descriptions', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'Elektronikai termékek'
        )

        expect(wrapper.text()).toContain(
            'Laptop kategória'
        )
    })

    it('renders parent category name when parent exists', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Elektronika')
    })

    it('renders fallback when category has no parent', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'There is no such thing.'
        )
    })

    it('renders creator username', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Admin User')
    })

    it('renders view links', () => {
        const wrapper = factory()

        const links = wrapper.findAll('a')

        expect(links.length).toBeGreaterThan(0)
    })

    it('renders edit buttons for user2', () => {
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

    it('does not render edit buttons without user2', () => {
        const wrapper = factory({
            user2: null,
        })

        expect(
            wrapper.find('a[title="Edit"]').exists()
        ).toBe(false)
    })

    it('renders delete buttons for user1', () => {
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

    it('does not render delete buttons without user1', () => {
        const wrapper = factory({
            user1: null,
        })

        expect(
            wrapper.find('button[title="Delete"]').exists()
        ).toBe(false)
    })

    it('passes the complete category to deleteCategory', async () => {
        const wrapper = factory({
            user1: {
                id: 10,
                role: 'admin',
            },
        })

        const deleteButton = wrapper.find(
            'button[title="Delete"]'
        )

        await deleteButton.trigger('click')

        expect(deleteCategory).toHaveBeenCalledTimes(1)
        expect(deleteCategory).toHaveBeenCalledWith(
            categories[0]
        )
    })

    it('does not render the back button on categories index', () => {
        mockRoute.name = 'categories.index'

        const wrapper = factory()

        expect(
            wrapper.find('a[title="Back"]').exists()
        ).toBe(false)
    })

    it('renders the back button outside categories index', () => {
        mockRoute.name = 'categories.show'

        const wrapper = factory()

        expect(
            wrapper.find('a[title="Back"]').exists()
        ).toBe(true)
    })
})