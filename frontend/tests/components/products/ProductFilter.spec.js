import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import ProductFilter from '@/components/products/ProductFilter.vue'

describe('ProductFilter', () => {
    function factory() {
        return mount(ProductFilter, {
            global: {
                stubs: {
                    FormKit: {
                        props: [
                            'type',
                            'name',
                            'modelValue',
                            'options',
                            'label',
                        ],

                        emits: ['update:modelValue', 'submit'],

                        template: `
                            <div>
                                <input
                                    v-if="type !== 'form'"
                                    :name="name"
                                    :value="modelValue"
                                    @input="
                                        $emit(
                                            'update:modelValue',
                                            $event.target.value
                                        )
                                    "
                                >

                                <slot />

                                <button
                                    v-if="type === 'form'"
                                    type="submit"
                                    @click.prevent="$emit('submit')"
                                >
                                    submit
                                </button>
                            </div>
                        `,
                    },
                },
            },
        })
    }

    it('renders the product filter component', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain(
            'Product Filters'
        )

        expect(wrapper.text()).toContain(
            'Filter'
        )

        expect(wrapper.text()).toContain(
            'Clear filters'
        )
    })

    it('renders the SKU filter', () => {
        const wrapper = factory()

        expect(
            wrapper.find('input[name="sku"]').exists()
        ).toBe(true)
    })

    it('renders the product name filter', () => {
        const wrapper = factory()

        expect(
            wrapper.find('input[name="name"]').exists()
        ).toBe(true)
    })

    it('renders the unit price filter', () => {
        const wrapper = factory()

        expect(
            wrapper.find('input[name="unit_price"]').exists()
        ).toBe(true)
    })

    it('renders the minimum stock filter', () => {
        const wrapper = factory()

        expect(
            wrapper.find('input[name="min_stock"]').exists()
        ).toBe(true)
    })

    it('renders the status filter', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Status')
        expect(wrapper.text()).toContain('Active')
        expect(wrapper.text()).toContain('Inactive')
    })

    it('emits filter with empty parameters when no filters are selected', async () => {
        const wrapper = factory()

        const form = wrapper.findComponent({
            name: 'FormKit',
        })

        await form.vm.$emit('submit')

        expect(wrapper.emitted('filter')).toBeTruthy()
        expect(wrapper.emitted('filter')[0]).toEqual([{}])
    })

    it('emits selected text filters', async () => {
        const wrapper = factory()

        const sku = wrapper.find('input[name="sku"]')
        const name = wrapper.find('input[name="name"]')

        await sku.setValue('ABC-123')
        await name.setValue('Laptop')

        const form = wrapper.findComponent({
            name: 'FormKit',
        })

        await form.vm.$emit('submit')

        expect(wrapper.emitted('filter')).toBeTruthy()

        expect(wrapper.emitted('filter')[0][0]).toEqual({
            sku: 'ABC-123',
            name: 'Laptop',
        })
    })

    it('emits numeric filters', async () => {
        const wrapper = factory()

        await wrapper
            .find('input[name="unit_price"]')
            .setValue('29990')

        await wrapper
            .find('input[name="min_stock"]')
            .setValue('5')

        const form = wrapper.findComponent({
            name: 'FormKit',
        })

        await form.vm.$emit('submit')

        expect(wrapper.emitted('filter')[0][0]).toEqual({
            unit_price: '29990',
            min_stock: '5',
        })
    })

    it('does not include empty filters', async () => {
        const wrapper = factory()

        await wrapper
            .find('input[name="name"]')
            .setValue('Laptop')

        const form = wrapper.findComponent({
            name: 'FormKit',
        })

        await form.vm.$emit('submit')

        expect(wrapper.emitted('filter')[0][0]).toEqual({
            name: 'Laptop',
        })
    })

    it('clears all filters', async () => {
        const wrapper = factory()

        await wrapper
            .find('input[name="name"]')
            .setValue('Laptop')

        await wrapper
            .find('button[type="button"]')
            .trigger('click')

        expect(wrapper.emitted('filter')).toBeTruthy()

        expect(
            wrapper.emitted('filter').at(-1)
        ).toEqual([{}])
    })
})