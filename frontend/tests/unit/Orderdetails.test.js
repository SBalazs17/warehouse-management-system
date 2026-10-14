import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest'
import { mount, flushPromises, RouterLinkStub } from '@vue/test-utils'

import OrderDetails from '@components/orders/OrderDetails.vue'

const { deleteOrder, push } = vi.hoisted(() => ({
    deleteOrder: vi.fn(),
    push: vi.fn(),
}))

vi.mock('@stores/OrderStore.mjs', () => ({
    useOrderStore: () => ({ deleteOrder }),
}))

vi.mock('vue-router', async (importOriginal) => ({
    ...(await importOriginal()),
    useRouter: () => ({ push }),
}))

function makeOrder(overrides = {}) {
    return {
        id: 12,
        status: 'pending',
        expected_date: '2026-10-01',
        created_at: '2026-09-20 10:00:00',
        updated_at: '2026-09-21 11:00:00',
        notes: null,
        partner: { name: 'Teszt Partner Kft.', type: 'customer' },
        user: { name: 'Admin User' },
        items: [
            {
                id: 1,
                product: { name: 'Logitech G432' },
                quantity: 2,
                unit_price: 12.5,
                line_total: 25,
            },
        ],
        ...overrides,
    }
}

function makeShipping(overrides = {}) {
    return {
        id: 5,
        delivery_method: 'HOME_DELIVERY',
        pickup_point_code: null,
        name: 'Kovács János',
        phone: '+36-20-123-4567',
        email: 'janos@test.hu',
        country: 'Hungary',
        postcode: '1052',
        city: 'Budapest',
        street: 'Magyar utca',
        house_number: '2',
        ...overrides,
    }
}

function mountComponent(order = {}, shippingDetails = null) {
    return mount(OrderDetails, {
        props: {
            order: makeOrder(order),
            shippingDetails,
        },
        global: {
            stubs: { RouterLink: RouterLinkStub },
        },
    })
}

beforeEach(() => {
    deleteOrder.mockReset()
    push.mockReset()
})

afterEach(() => {
    vi.restoreAllMocks()
})


describe('OrderDetails - order information', () => {
    it('renders the order number in the header', () => {
        const wrapper = mountComponent()

        expect(wrapper.find('h2').text()).toBe('Order ORD-12')
    })

    it('renders partner, expected date, creator and partner type', () => {
        const wrapper = mountComponent()
        const text = wrapper.text()

        expect(text).toContain('Teszt Partner Kft.')
        expect(text).toContain('2026-10-01')
        expect(text).toContain('Admin User')
        expect(text).toContain('customer')
    })

    it('shows a dash when optional fields are missing', () => {
        const wrapper = mountComponent({
            expected_date: null,
            user: null,
            partner: { name: null, type: null },
        })

        expect(wrapper.text()).toContain('–')
        expect(wrapper.text()).not.toContain('Admin User')
    })

    it('shows "Completed" instead of "done"', () => {
        const wrapper = mountComponent({ status: 'done' })

        expect(wrapper.find('span').text()).toBe('Completed')
    })

    it('shows the raw status for other statuses', () => {
        const wrapper = mountComponent({ status: 'picking' })

        expect(wrapper.find('span').text()).toBe('picking')
    })

    it.each([
        ['pending', 'text-amber-800'],
        ['confirmed', 'text-blue-800'],
        ['picking', 'text-purple-800'],
        ['done', 'text-green-800'],
        ['cancelled', 'text-yellow-800'],
        ['unknown', 'text-slate-800'],
    ])('uses the right color for status "%s"', (status, expectedClass) => {
        const wrapper = mountComponent({ status })

        expect(wrapper.find('span').classes()).toContain(expectedClass)
    })

    it('links back to the order list and to the edit page', () => {
        const wrapper = mountComponent()
        const links = wrapper.findAllComponents(RouterLinkStub)

        expect(links[0].props('to')).toEqual({ name: 'orders.index' })
        expect(links[1].props('to')).toEqual({ name: 'orders.edit', params: { id: 12 } })
    })
})


describe('OrderDetails - order items', () => {
    it('renders each item with formatted prices', () => {
        const wrapper = mountComponent()
        const cells = wrapper.findAll('tbody tr')[0].findAll('td')

        expect(cells[0].text()).toBe('Logitech G432')
        expect(cells[1].text()).toBe('2')
        expect(cells[2].text()).toBe('12.50 €')
        expect(cells[3].text()).toBe('25.00 €')
    })

    it('shows 0.00 € when a price is missing', () => {
        const wrapper = mountComponent({
            items: [{ id: 1, product: { name: 'X' }, quantity: 1, unit_price: null, line_total: undefined }],
        })
        const cells = wrapper.findAll('tbody tr')[0].findAll('td')

        expect(cells[2].text()).toBe('0.00 €')
        expect(cells[3].text()).toBe('0.00 €')
    })

    it('shows "No items." when the order has no items', () => {
        const wrapper = mountComponent({ items: [] })

        expect(wrapper.text()).toContain('No items.')
    })

    it('does not show "No items." when the order has items', () => {
        const wrapper = mountComponent()

        expect(wrapper.text()).not.toContain('No items.')
    })
})


describe('OrderDetails - notes', () => {
    it('shows the notes section when the order has notes', () => {
        const wrapper = mountComponent({ notes: 'Morning delivery.' })

        expect(wrapper.text()).toContain('NOTES')
        expect(wrapper.text()).toContain('Morning delivery.')
    })

    it('hides the notes section when the order has no notes', () => {
        const wrapper = mountComponent({ notes: null })

        expect(wrapper.text()).not.toContain('NOTES')
    })
})


describe('OrderDetails - shipping', () => {
    it('shows a placeholder when there are no shipping details', () => {
        const wrapper = mountComponent({}, null)

        expect(wrapper.text()).toContain('No shipping details added yet.')
        expect(wrapper.text()).not.toContain('SHIPPING')
    })

    it('shows the full address for home delivery', () => {
        const wrapper = mountComponent({}, makeShipping())
        const text = wrapper.text()

        expect(text).toContain('Home delivery')
        expect(text).toContain('Kovács János')
        expect(text).toContain('Budapest')
        expect(text).toContain('Magyar utca 2')
        expect(text).not.toContain('Pickup point code')
    })

    it('shows the pickup point code and hides the address for a parcel box', () => {
        const wrapper = mountComponent({}, makeShipping({
            delivery_method: 'GLS_BOX',
            pickup_point_code: 'GLS-1234',
        }))
        const text = wrapper.text()

        expect(text).toContain('GLS Box')
        expect(text).toContain('Pickup point code')
        expect(text).toContain('GLS-1234')
        expect(text).not.toContain('Postcode')
        expect(text).not.toContain('Magyar utca')
    })

    it('shows the raw delivery method when it has no label', () => {
        const wrapper = mountComponent({}, makeShipping({ delivery_method: 'DRONE' }))

        expect(wrapper.text()).toContain('DRONE')
    })
})


describe('OrderDetails - delete', () => {
    it('does nothing when the user cancels the confirmation', async () => {
        vi.spyOn(window, 'confirm').mockReturnValue(false)
        const wrapper = mountComponent()

        await wrapper.find('button[title="Delete"]').trigger('click')
        await flushPromises()

        expect(deleteOrder).not.toHaveBeenCalled()
        expect(push).not.toHaveBeenCalled()
    })

    it('asks for confirmation with the order number', async () => {
        const confirmSpy = vi.spyOn(window, 'confirm').mockReturnValue(false)
        const wrapper = mountComponent()

        await wrapper.find('button[title="Delete"]').trigger('click')

        expect(confirmSpy).toHaveBeenCalledWith('Are you sure you want to delete order "ORD-12"?')
    })

    it('deletes the order and redirects to the list', async () => {
        vi.spyOn(window, 'confirm').mockReturnValue(true)
        deleteOrder.mockResolvedValue()
        const wrapper = mountComponent()

        await wrapper.find('button[title="Delete"]').trigger('click')
        await flushPromises()

        expect(deleteOrder).toHaveBeenCalledWith(12)
        expect(push).toHaveBeenCalledWith({ name: 'orders.index' })
    })

    it('shows the API error message and stays on the page', async () => {
        vi.spyOn(window, 'confirm').mockReturnValue(true)
        deleteOrder.mockRejectedValue({
            response: { data: { message: 'Only pending orders can be deleted.' } },
        })
        const wrapper = mountComponent({ status: 'confirmed' })

        await wrapper.find('button[title="Delete"]').trigger('click')
        await flushPromises()

        expect(wrapper.text()).toContain('Only pending orders can be deleted.')
        expect(push).not.toHaveBeenCalled()
    })

    it('shows a default error message when the API gives none', async () => {
        vi.spyOn(window, 'confirm').mockReturnValue(true)
        deleteOrder.mockRejectedValue(new Error('Network Error'))
        const wrapper = mountComponent()

        await wrapper.find('button[title="Delete"]').trigger('click')
        await flushPromises()

        expect(wrapper.text()).toContain('The order cannot be canceled.')
        expect(push).not.toHaveBeenCalled()
    })
})