import { describe, it, expect } from 'vitest'
import {
  findInventory,
  locationsOfProduct,
  stockInWarehouse,
  pickableQuantity,
  searchProducts,
  mainWarehouseOf,
  itemsToMove,
  canBeMoved
} from '@utils/stock.mjs'

const inventories = [
  {
    id: 1,
    product: { id: 10 },
    warehouse: { id: 1 },
    location: { id: 100, code: 'A-1-1' },
    quantity: 50,
    reserved_quantity: 10
  },
  {
    id: 2,
    product: { id: 10 },
    warehouse: { id: 1 },
    location: { id: 101, code: 'A-1-2' },
    quantity: 0,
    reserved_quantity: 0
  },
  {
    id: 3,
    product: { id: 10 },
    warehouse: { id: 2 },
    location: { id: 200, code: 'B-2-1' },
    quantity: 30,
    reserved_quantity: 30
  },
  {
    id: 4,
    product_id: 11,
    warehouse_id: 1,
    location_id: 100,
    quantity: 5,
    reserved_quantity: 0
  }
]

describe('findInventory', () => {
  it('finds the row of a product on a bin', () => {
    expect(findInventory(inventories, 10, 100).id).toBe(1)
  })

  it('works with flat ids as well', () => {
    expect(findInventory(inventories, 11, 100).id).toBe(4)
  })

  it('returns undefined when the product is not on that bin', () => {
    expect(findInventory(inventories, 10, 999)).toBeUndefined()
  })
})

describe('locationsOfProduct', () => {
  it('lists the bins that hold the product', () => {
    expect(locationsOfProduct(inventories, 10)).toEqual(['A-1-1', 'B-2-1'])
  })

  it('skips the empty bins', () => {
    expect(locationsOfProduct(inventories, 10)).not.toContain('A-1-2')
  })

  it('can be limited to one warehouse', () => {
    expect(locationsOfProduct(inventories, 10, 1)).toEqual(['A-1-1'])
  })
})

describe('stockInWarehouse', () => {
  it('adds up the quantities of one warehouse', () => {
    expect(stockInWarehouse(inventories, 10, 1)).toBe(50)
  })

  it('returns zero for an empty warehouse', () => {
    expect(stockInWarehouse(inventories, 10, 3)).toBe(0)
  })
})

describe('pickableQuantity', () => {
  it('takes the smaller of the stock and the reservation', () => {
    expect(pickableQuantity({ quantity: 100, reserved_quantity: 40 })).toBe(40)
    expect(pickableQuantity({ quantity: 20, reserved_quantity: 40 })).toBe(20)
  })

  it('returns zero without an inventory row', () => {
    expect(pickableQuantity(null)).toBe(0)
  })
})

describe('searchProducts', () => {
  const products = [
    { id: 1, name: 'Lenovo V14 G5', sku: 'RNI-KBE-59852' },
    { id: 2, name: 'Samsung Galaxy S26', sku: 'AQI-GQL-54449' }
  ]

  it('gives back everything for an empty search', () => {
    expect(searchProducts(products, '   ')).toHaveLength(2)
  })

  it('finds by name', () => {
    expect(searchProducts(products, 'lenovo')).toHaveLength(1)
  })

  it('finds by sku', () => {
    expect(searchProducts(products, 'aqi-gql')[0].id).toBe(2)
  })

  it('finds nothing for an unknown text', () => {
    expect(searchProducts(products, 'nokia')).toHaveLength(0)
  })
})

describe('mainWarehouseOf', () => {
  const items = [
    { id: 1, quantity: 2, inventory: { warehouse: { id: 1 }, quantity: 10 } },
    { id: 2, quantity: 3, inventory: { warehouse: { id: 1 }, quantity: 10 } },
    { id: 3, quantity: 1, inventory: { warehouse: { id: 2 }, quantity: 10 } }
  ]

  it('picks the warehouse with the most items', () => {
    expect(mainWarehouseOf(items)).toBe(1)
  })

  it('returns null when no item has a warehouse', () => {
    expect(mainWarehouseOf([{ id: 1, quantity: 1 }])).toBeNull()
  })

  it('lists the items that have to be moved', () => {
    expect(itemsToMove(items, 1)).toHaveLength(1)
    expect(itemsToMove(items, 1)[0].id).toBe(3)
  })
})

describe('canBeMoved', () => {
  it('is true when every item has enough stock', () => {
    const items = [{ quantity: 5, inventory: { quantity: 10 } }]

    expect(canBeMoved(items)).toBe(true)
  })

  it('is false when one item has less stock than needed', () => {
    const items = [
      { quantity: 5, inventory: { quantity: 10 } },
      { quantity: 50, inventory: { quantity: 10 } }
    ]

    expect(canBeMoved(items)).toBe(false)
  })

  it('is false when an item has no inventory row', () => {
    expect(canBeMoved([{ quantity: 1 }])).toBe(false)
  })
})