import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import CategoryCard from '@/components/categories/CategoryCard.vue'

describe('CategoryCard', () => {

  const props = {
    name: 'Informatika',
    description: 'IT eszközök',
    parent: null,
    username: 'Admin',
    userId: 1,
    categoryId: 5,
    deleteCategory: () => {},
    user: {},
  }

  it('renders category name', () => {
    const wrapper = mount(CategoryCard, { props })

    expect(wrapper.text()).toContain(
      'Informatika'
    )
  })

  it('renders description', () => {
    const wrapper = mount(CategoryCard, { props })

    expect(wrapper.text()).toContain(
      'IT eszközök'
    )
  })

  it('renders creator', () => {
    const wrapper = mount(CategoryCard, { props })

    expect(wrapper.text()).toContain(
      'Admin'
    )
  })

})