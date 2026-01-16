<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation -->
    <nav class="bg-slate-800/80 backdrop-blur-lg border-b border-slate-700 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center gap-3">
            <NuxtLink to="/dashboard" class="flex items-center gap-3">
              <div class="w-10 h-10 bg-primary-600/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <span class="text-xl font-bold text-white">My App</span>
            </NuxtLink>
          </div>
          <div class="flex items-center gap-4">
            <NuxtLink to="/dashboard" class="text-slate-400 hover:text-white">Dashboard</NuxtLink>
            <NuxtLink to="/profile" class="text-slate-400 hover:text-white">Profile</NuxtLink>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="flex justify-between items-center mb-8">
        <div>
          <h1 class="text-3xl font-bold text-white mb-2">สินค้าของฉัน</h1>
          <p class="text-slate-400">จัดการสินค้าทั้งหมด</p>
        </div>
        <NuxtLink to="/products/create" class="btn btn-primary">
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          เพิ่มสินค้า
        </NuxtLink>
      </div>

      <!-- Search -->
      <div class="mb-6">
        <input
          v-model="search"
          type="text"
          class="input"
          placeholder="ค้นหาสินค้า..."
          @input="handleSearch"
        />
      </div>

      <!-- Loading -->
      <div v-if="isLoading" class="text-center py-12">
        <svg class="animate-spin h-12 w-12 text-primary-400 mx-auto" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        <p class="text-slate-400 mt-4">กำลังโหลด...</p>
      </div>

      <!-- Products Grid -->
      <div v-else-if="products.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="product in products"
          :key="product.id"
          class="card overflow-hidden hover:scale-105 transition-transform cursor-pointer"
          @click="$router.push(`/products/${product.id}`)"
        >
          <!-- Product Image -->
          <div class="relative w-full h-48 bg-slate-700 overflow-hidden">
            <img
              v-if="product.image && product.image.trim() && !hasImageError(product.id)"
              :src="getImageUrl(product.image)"
              :alt="product.name"
              class="w-full h-full object-cover"
              @error="handleImageError($event, product.id)"
              @load="handleImageLoad($event, product.id)"
            />
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg class="w-16 h-16 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <!-- Status Badge -->
            <span
              :class="product.is_active ? 'bg-green-500/90 text-white' : 'bg-red-500/90 text-white'"
              class="absolute top-2 right-2 px-3 py-1 rounded-full text-xs font-medium"
            >
              {{ product.is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
            </span>
          </div>

          <!-- Product Info -->
          <div class="p-6">
            <h3 class="text-xl font-bold text-white mb-2 line-clamp-1">{{ product.name }}</h3>
            <p class="text-2xl font-bold text-primary-400 mb-3">฿{{ formatPrice(product.price) }}</p>
            <p class="text-slate-400 text-sm mb-4 line-clamp-2">{{ product.description || 'ไม่มีรายละเอียด' }}</p>
            <div class="flex justify-between items-center text-sm">
              <span class="text-slate-400">คงเหลือ: <span class="text-white font-medium">{{ product.stock }}</span></span>
              <NuxtLink
                :to="`/products/${product.id}`"
                class="text-primary-400 hover:text-primary-300 font-medium"
                @click.stop
              >
                ดูรายละเอียด →
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-700/50 rounded-full mb-4">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
          </svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">ยังไม่มีสินค้า</h3>
        <p class="text-slate-400 mb-6">เริ่มต้นด้วยการเพิ่มสินค้าแรกของคุณ</p>
        <NuxtLink to="/products/create" class="btn btn-primary">
          เพิ่มสินค้าแรก
        </NuxtLink>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
// Page meta
definePageMeta({
  middleware: 'auth',
})

// Types
interface Product {
  id: number
  name: string
  description?: string
  price: number
  stock: number
  image?: string
  is_active: boolean
  user_id: number
  created_at: string
  updated_at: string
}

// Composables
const { token } = useAuth()
const config = useRuntimeConfig()

// State
const products = ref<Product[]>([])
const isLoading = ref(true)
const search = ref('')
let searchTimeout: NodeJS.Timeout | null = null

// Methods
const fetchProducts = async (searchTerm = '') => {
  isLoading.value = true
  try {
    const params = new URLSearchParams()
    if (searchTerm) params.append('search', searchTerm)

    const response = await $fetch<{ data: Product[] }>(`${config.public.apiBase}/products?${params}`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
    })

    products.value = response.data || []
    
    // Debug: ตรวจสอบข้อมูลสินค้า
    if (import.meta.dev) {
      console.log('Products loaded:', products.value)
      products.value.forEach(product => {
        console.log(`Product ${product.id} - Image:`, product.image)
      })
    }
  } catch (error) {
    console.error('Error fetching products:', error)
    products.value = []
  } finally {
    isLoading.value = false
  }
}

const handleSearch = () => {
  if (searchTimeout) clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchProducts(search.value)
  }, 500)
}

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('th-TH', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(price)
}

const getImageUrl = (image: string) => {
  if (!image) return ''
  
  // ถ้าเป็น full URL แล้ว ให้ใช้เลย
  if (image.startsWith('http://') || image.startsWith('https://')) {
    return image
  }
  
  // ถ้าเป็น relative path ให้เพิ่ม base URL
  if (image.startsWith('/storage/')) {
    return `${config.public.apiBase.replace('/api', '')}${image}`
  }
  
  // ถ้าเป็น path ที่ไม่มี /storage/ ให้เพิ่ม
  if (!image.startsWith('/')) {
    return `${config.public.apiBase.replace('/api', '')}/storage/${image}`
  }
  
  return image
}

const imageErrors = ref<Set<number>>(new Set())

const handleImageError = (event: Event, productId?: number) => {
  const img = event.target as HTMLImageElement
  if (productId) {
    imageErrors.value.add(productId)
  }
  console.error(`Image load error for product ${productId}:`, img.src)
  img.style.display = 'none'
}

const handleImageLoad = (event: Event, productId?: number) => {
  if (productId) {
    imageErrors.value.delete(productId)
  }
  console.log(`Image loaded successfully for product ${productId}`)
}

const hasImageError = (productId: number) => {
  return imageErrors.value.has(productId)
}

// Lifecycle
onMounted(() => {
  fetchProducts()
})
</script>
