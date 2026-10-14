import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import ProductCard from '@/components/products/ProductCard.vue'

describe('ProductCard', () => {

  it('renders product name', () => {

    const wrapper = mount(ProductCard, {
      props: {
        products: [
          {
            id: 1,
            name: 'Lenovo V14',
            sku: 'LEN-001',
            unit_price: 500,
            unit: 'pcs',
          },
        ],
      },
    })

    expect(wrapper.text()).toContain(
      'Lenovo V14'
    )
  })

  it('renders SKU', () => {

    const wrapper = mount(ProductCard, {
      props: {
        products: [
          {
            id: 1,
            name: 'Lenovo V14',
            sku: 'LEN-001',
          },
        ],
      },
    })

    expect(wrapper.text()).toContain(
      'LEN-001'
    )
  })

})