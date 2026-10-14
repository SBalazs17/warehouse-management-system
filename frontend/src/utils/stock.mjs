export function sameId(first, second) {
  return Number(first) === Number(second)
}

export function productIdOf(item) {
  if (item.product) return item.product.id

  return item.product_id
}

export function warehouseIdOf(inventory) {
  if (inventory.warehouse) return inventory.warehouse.id

  return inventory.warehouse_id
}

function locationIdOf(inventory) {
  if (inventory.location) return inventory.location.id

  return inventory.location_id
}

export function findInventory(inventories, productId, locationId) {
  for (const inventory of inventories) {
    const sameProduct = sameId(productIdOf(inventory), productId)
    const sameLocation = sameId(locationIdOf(inventory), locationId)

    if (sameProduct && sameLocation) return inventory
  }

  return undefined
}

export function locationsOfProduct(inventories, productId, warehouseId = null) {
  const codes = []

  for (const inventory of inventories) {
    if (!sameId(productIdOf(inventory), productId)) continue
    if (warehouseId && !sameId(warehouseIdOf(inventory), warehouseId)) continue
    if (inventory.quantity <= 0) continue
    if (!inventory.location || !inventory.location.code) continue

    codes.push(inventory.location.code)
  }

  return codes
}

export function stockInWarehouse(inventories, productId, warehouseId) {
  let total = 0

  for (const inventory of inventories) {
    if (!sameId(productIdOf(inventory), productId)) continue
    if (!sameId(warehouseIdOf(inventory), warehouseId)) continue

    total += inventory.quantity
  }

  return total
}

export function pickableQuantity(inventory) {
  if (!inventory) return 0

  return Math.min(inventory.quantity, inventory.reserved_quantity)
}

function freeQuantity(inventory) {
  return Math.max(inventory.quantity - inventory.reserved_quantity, 0)
}

function availableInBin(inventory, item) {
  const free = freeQuantity(inventory)

  if (!item.inventory || !sameId(inventory.id, item.inventory.id)) return free

  const ownReserved = Math.min(item.quantity, inventory.reserved_quantity)

  return free + ownReserved
}

export function binsForItem(item, inventories, warehouseId = null) {
  const productId = productIdOf(item)

  let scopeId = warehouseId

  if (!scopeId && item.inventory) {
    scopeId = warehouseIdOf(item.inventory)
  }

  if (!productId || !scopeId) return []

  const bins = []

  for (const inventory of inventories) {
    if (!sameId(productIdOf(inventory), productId)) continue
    if (!sameId(warehouseIdOf(inventory), scopeId)) continue

    const available = availableInBin(inventory, item)

    if (available <= 0) continue

    bins.push({
      id: inventory.id,
      code: inventory.location ? inventory.location.code : '',
      available: available
    })
  }

  bins.sort((first, second) => second.available - first.available)

  return bins
}

export function stockElsewhere(item, inventories, warehouseId) {
  const productId = productIdOf(item)
  const rows = []

  for (const inventory of inventories) {
    if (!sameId(productIdOf(inventory), productId)) continue
    if (sameId(warehouseIdOf(inventory), warehouseId)) continue

    const free = freeQuantity(inventory)

    if (free <= 0) continue

    const name = inventory.warehouse ? inventory.warehouse.name : ''
    const row = rows.find((existing) => existing.warehouse === name)

    if (row) {
      row.quantity += free
    } else {
      rows.push({ warehouse: name, quantity: free })
    }
  }

  rows.sort((first, second) => second.quantity - first.quantity)

  return rows
}

export function shortageOf(item, inventories, warehouseId) {
  const bins = binsForItem(item, inventories, warehouseId)

  let available = 0

  for (const bin of bins) {
    available += bin.available
  }

  return Math.max(item.quantity - available, 0)
}

export function missingItemsOf(items, inventories, warehouseId) {
  const result = []

  for (const item of items) {
    const missing = shortageOf(item, inventories, warehouseId)

    if (missing === 0) continue

    result.push({
      product_id: productIdOf(item),
      name: item.product ? item.product.name : '#' + productIdOf(item),
      missing: missing
    })
  }

  return result
}

function productMatches(product, needle) {
  const name = product.name.toLowerCase()
  const sku = String(product.sku ?? '').toLowerCase()
  const ean = String(product.ean ?? '').toLowerCase()

  return name.includes(needle) || sku.includes(needle) || ean.includes(needle)
}

export function searchProducts(products, text) {
  const needle = text.trim().toLowerCase()

  if (needle === '') return products

  const result = []

  for (const product of products) {
    if (productMatches(product, needle)) {
      result.push(product)
    }
  }

  return result
}

export function mainWarehouseOf(items) {
  const counts = {}

  for (const item of items) {
    if (!item.inventory || !item.inventory.warehouse) continue

    const id = item.inventory.warehouse.id

    if (counts[id] === undefined) {
      counts[id] = 0
    }

    counts[id] += 1
  }

  let bestId = null
  let bestCount = 0

  for (const id in counts) {
    if (counts[id] > bestCount) {
      bestId = Number(id)
      bestCount = counts[id]
    }
  }

  return bestId
}

export function itemsToMove(items, targetWarehouseId) {
  const result = []

  for (const item of items) {
    const warehouse = item.inventory ? item.inventory.warehouse : null
    const warehouseId = warehouse ? warehouse.id : null

    if (!sameId(warehouseId, targetWarehouseId)) {
      result.push(item)
    }
  }

  return result
}

export function canBeMoved(items) {
  for (const item of items) {
    if (!item.inventory) return false
    if (item.inventory.quantity < item.quantity) return false
  }

  return true
}