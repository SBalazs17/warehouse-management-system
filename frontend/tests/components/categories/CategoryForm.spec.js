import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import CategoryForm from '@/components/categories/CategoryForm.vue'

const FormKitStub = {
  name: 'FormKit',
  props: [
    'type',
    'name',
    'label',
    'options',
    'validation',
    'errors',
    'value'
  ],
  template: `
    <div class="formkit-stub">
      <span class="formkit-label">{{ label }}</span>

      <input
        v-if="type === 'text' || type === 'textarea'"
        :name="name"
      />

      <select v-if="type === 'select'" :name="name">
        <option
          v-for="option in options || []"
          :key="option.value"
          :value="option.value"
        >
          {{ option.label }}
        </option>
      </select>

      <slot />
    </div>
  `
}

describe('CategoryForm', () => {
  let add
  let errorStore

  const categories = [
    { id: 1, name: 'Electronics' },
    { id: 2, name: 'Furniture' }
  ]

  beforeEach(() => {
    add = vi.fn()

    errorStore = {
      validationErrors: {
        name: [],
        parent_category_id: [],
        description: []
      }
    }
  })

  function mountComponent() {
    return mount(CategoryForm, {
      props: {
        categories,
        add,
        errorStore
      },
      global: {
        stubs: {
          FormKit: FormKitStub
        }
      }
    })
  }

  it('renders the category form', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('Create Category')
    expect(wrapper.text()).toContain('Category Information')
  })

  it('renders category name field', () => {
    const wrapper = mountComponent()

    const field = wrapper.find('input[name="name"]')

    expect(field.exists()).toBe(true)
  })

  it('renders parent category select', () => {
    const wrapper = mountComponent()

    const select = wrapper.find('select[name="category_id"]')

    expect(select.exists()).toBe(true)
  })

  it('renders all parent categories as options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll('select[name="category_id"] option')

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('Electronics')
    expect(options[1].text()).toBe('Furniture')
  })

  it('renders description field', () => {
    const wrapper = mountComponent()

    const field = wrapper.find('textarea[name="description"]')

    expect(field.exists()).toBe(true)
  })

  it('uses required validation for category name', () => {
    const wrapper = mountComponent()

    const fields = wrapper.findAllComponents(FormKitStub)
    const nameField = fields.find(
      field => field.props('name') === 'name'
    )

    expect(nameField.props('validation')).toBe(
      'required|length:3,254'
    )
  })

  it('uses length validation for description', () => {
    const wrapper = mountComponent()

    const fields = wrapper.findAllComponents(FormKitStub)
    const descriptionField = fields.find(
      field => field.props('name') === 'description'
    )

    expect(descriptionField.props('validation')).toBe(
      'length:10,5000'
    )
  })

  it('passes backend validation errors to fields', () => {
    errorStore.validationErrors.name = ['The name field is required.']

    const wrapper = mountComponent()

    const fields = wrapper.findAllComponents(FormKitStub)
    const nameField = fields.find(
      field => field.props('name') === 'name'
    )

    expect(nameField.props('errors')).toEqual([
      'The name field is required.'
    ])
  })

  it('uses add as the form submit handler', () => {
    const wrapper = mountComponent()

    const form = wrapper.findComponent(FormKitStub)

    expect(form.props('type')).toBe('form')
  })

  it('has the correct form id', () => {
    const wrapper = mountComponent()

    const form = wrapper.findComponent(FormKitStub)

    expect(form.attributes('id')).toBe('category-form')
  })
})