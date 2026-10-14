import {
    describe,
    it,
    expect,
} from 'vitest'

import { mount } from '@vue/test-utils'

import CategorySwitch from '@/components/categories/CategorySwitch.vue'

describe('CategorySwitch', () => {
    function factory() {
        return mount(CategorySwitch, {
            global: {
                stubs: {
                    FormKit: {
                        name: 'FormKit',

                        props: [
                            'type',
                            'name',
                            'options',
                            'modelValue',
                            'label',
                            'actions',
                        ],

                        emits: [
                            'update:modelValue',
                            'submit',
                        ],

                        template: `
                            <div>
                                <label v-if="type === 'select'">
                                    {{ label }}

                                    <select
                                        :name="name"
                                        :value="modelValue"
                                        @change="
                                            $emit(
                                                'update:modelValue',
                                                $event.target.value
                                            )
                                        "
                                    >
                                        <option
                                            v-for="option in options"
                                            :key="option"
                                            :value="option"
                                        >
                                            {{ option }}
                                        </option>
                                    </select>
                                </label>

                                <button
                                    v-if="type === 'submit'"
                                    type="submit"
                                >
                                    {{ label }}
                                </button>

                                <form
                                    v-if="type === 'form'"
                                    @submit.prevent="
                                        $emit('submit', {
                                            view_mode: $event.target.querySelector('select')?.value
                                        })
                                    "
                                >
                                    <slot />
                                </form>

                                <slot v-if="type !== 'form'" />
                            </div>
                        `,
                    },
                },
            },
        })
    }

    it('renders the view mode selector', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('View mode')
    })

    it('contains Tree option', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Tree')
    })

    it('contains Table option', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Table')
    })

    it('renders the Switch button', () => {
        const wrapper = factory()

        expect(wrapper.text()).toContain('Switch')
    })

    it('emits Tree when Tree mode is submitted', async () => {
        const wrapper = factory()

        const select = wrapper.find(
            'select[name="view_mode"]'
        )

        expect(select.exists()).toBe(true)

        await select.setValue('Tree')

        const form = wrapper.findComponent({
            name: 'FormKit',
        })

        expect(form.exists()).toBe(true)

        await form.vm.$emit('submit', {
            view_mode: 'Tree',
        })

        expect(
            wrapper.emitted('filter-change')
        ).toBeTruthy()

        expect(
            wrapper.emitted('filter-change')[0]
        ).toEqual(['Tree'])
    })

    it('emits Table when Table mode is submitted', async () => {
        const wrapper = factory()

        const select = wrapper.find(
            'select[name="view_mode"]'
        )

        expect(select.exists()).toBe(true)

        await select.setValue('Table')

        const form = wrapper.findComponent({
            name: 'FormKit',
        })

        expect(form.exists()).toBe(true)

        await form.vm.$emit('submit', {
            view_mode: 'Table',
        })

        expect(
            wrapper.emitted('filter-change')
        ).toBeTruthy()

        expect(
            wrapper.emitted('filter-change')[0]
        ).toEqual(['Table'])
    })
})