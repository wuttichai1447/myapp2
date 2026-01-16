<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation -->
    <nav class="bg-slate-800/80 backdrop-blur-lg border-b border-slate-700 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-600/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <span class="text-xl font-bold text-white">My App</span>
          </div>

          <!-- User Menu -->
          <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block">
              <p class="text-white font-medium">{{ user?.name }}</p>
              <p class="text-sm text-slate-400">{{ user?.email }}</p>
            </div>
            <NuxtLink
              to="/profile"
              class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold hover:bg-primary-500 transition-colors"
              title="จัดการโปรไฟล์"
            >
              {{ userInitial }}
            </NuxtLink>
            <button
              @click="handleLogout"
              :disabled="isLoading"
              class="btn btn-danger"
            >
              <span v-if="isLoading">...</span>
              <span v-else>ออกจากระบบ</span>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Welcome Section -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">
          สวัสดี, {{ user?.name }} 👋
        </h1>
        <p class="text-slate-400">ยินดีต้อนรับสู่ Dashboard</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-slate-400 text-sm">สินค้าทั้งหมด</p>
              <p class="text-2xl font-bold text-white mt-1">{{ statistics.total_products || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Active Products -->
        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-slate-400 text-sm">เปิดใช้งาน</p>
              <p class="text-2xl font-bold text-white mt-1">{{ statistics.active_products || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Inactive Products -->
        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-slate-400 text-sm">ปิดใช้งาน</p>
              <p class="text-2xl font-bold text-white mt-1">{{ statistics.inactive_products || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Total Value -->
        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-slate-400 text-sm">มูลค่ารวม</p>
              <p class="text-2xl font-bold text-white mt-1">฿{{ formatPrice(statistics.total_value || 0) }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-500/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <NuxtLink to="/products" class="card p-6 hover:scale-105 transition-transform cursor-pointer">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary-600/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-white">จัดการสินค้า</h3>
              <p class="text-slate-400 text-sm">ดูและจัดการสินค้าทั้งหมด</p>
            </div>
          </div>
        </NuxtLink>

        <NuxtLink to="/products/create" class="card p-6 hover:scale-105 transition-transform cursor-pointer">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-600/20 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-white">เพิ่มสินค้าใหม่</h3>
              <p class="text-slate-400 text-sm">สร้างสินค้าใหม่ในระบบ</p>
            </div>
          </div>
        </NuxtLink>
      </div>

      <!-- Recent Products & Low Stock -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Recent Products -->
        <div class="card p-6">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-white">สินค้าล่าสุด</h2>
            <NuxtLink to="/products" class="text-primary-400 hover:text-primary-300 text-sm">
              ดูทั้งหมด →
            </NuxtLink>
          </div>
          <div v-if="isLoadingStats" class="text-center py-8">
            <svg class="animate-spin h-8 w-8 text-primary-400 mx-auto" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
          </div>
          <div v-else-if="statistics.recent_products && statistics.recent_products.length > 0" class="space-y-3">
            <NuxtLink
              v-for="product in statistics.recent_products"
              :key="product.id"
              :to="`/products/${product.id}`"
              class="flex items-center gap-4 p-3 bg-slate-700/50 rounded-lg hover:bg-slate-700 transition-colors"
            >
              <div class="w-16 h-16 bg-slate-600 rounded-lg overflow-hidden flex-shrink-0">
                <img
                  v-if="product.image"
                  :src="getImageUrl(product.image)"
                  :alt="product.name"
                  class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full flex items-center justify-center">
                  <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
              <div class="flex-1 min-w-0">
                <h3 class="text-white font-medium truncate">{{ product.name }}</h3>
                <p class="text-primary-400 font-bold">฿{{ formatPrice(product.price) }}</p>
              </div>
            </NuxtLink>
          </div>
          <div v-else class="text-center py-8 text-slate-400">
            ยังไม่มีสินค้า
          </div>
        </div>

        <!-- Low Stock Products -->
        <div class="card p-6">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-white">สต็อกต่ำ</h2>
            <span v-if="statistics.out_of_stock_count > 0" class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-medium">
              หมดสต็อก: {{ statistics.out_of_stock_count }}
            </span>
          </div>
          <div v-if="isLoadingStats" class="text-center py-8">
            <svg class="animate-spin h-8 w-8 text-primary-400 mx-auto" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
          </div>
          <div v-else-if="statistics.low_stock_products && statistics.low_stock_products.length > 0" class="space-y-3">
            <NuxtLink
              v-for="product in statistics.low_stock_products"
              :key="product.id"
              :to="`/products/${product.id}`"
              class="flex items-center gap-4 p-3 bg-slate-700/50 rounded-lg hover:bg-slate-700 transition-colors"
            >
              <div class="w-16 h-16 bg-slate-600 rounded-lg overflow-hidden flex-shrink-0">
                <img
                  v-if="product.image"
                  :src="getImageUrl(product.image)"
                  :alt="product.name"
                  class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full flex items-center justify-center">
                  <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
              <div class="flex-1 min-w-0">
                <h3 class="text-white font-medium truncate">{{ product.name }}</h3>
                <p class="text-yellow-400 font-medium">คงเหลือ: <span class="font-bold">{{ product.stock }}</span> ชิ้น</p>
              </div>
            </NuxtLink>
          </div>
          <div v-else class="text-center py-8 text-slate-400">
            ไม่มีสินค้าที่สต็อกต่ำ
          </div>
        </div>
      </div>

      <!-- User Info Card -->
      <div class="card p-6">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-bold text-white">ข้อมูลบัญชี</h2>
          <NuxtLink to="/profile" class="btn btn-secondary text-sm">
            แก้ไขโปรไฟล์
          </NuxtLink>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="p-4 bg-slate-700/50 rounded-lg">
            <p class="text-slate-400 text-sm">ชื่อ</p>
            <p class="text-white font-medium mt-1">{{ user?.name }}</p>
          </div>
          <div class="p-4 bg-slate-700/50 rounded-lg">
            <p class="text-slate-400 text-sm">อีเมล</p>
            <p class="text-white font-medium mt-1">{{ user?.email }}</p>
          </div>
          <div class="p-4 bg-slate-700/50 rounded-lg">
            <p class="text-slate-400 text-sm">สร้างเมื่อ</p>
            <p class="text-white font-medium mt-1">{{ formatDate(user?.created_at) }}</p>
          </div>
          <div class="p-4 bg-slate-700/50 rounded-lg">
            <p class="text-slate-400 text-sm">อัปเดตล่าสุด</p>
            <p class="text-white font-medium mt-1">{{ formatDate(user?.updated_at) }}</p>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
// Page meta - require authentication
definePageMeta({
  middleware: 'auth',
})

// Composables
const { user, logout, isLoading, initAuth, token } = useAuth()
const config = useRuntimeConfig()

// State
const statistics = ref({
  total_products: 0,
  active_products: 0,
  inactive_products: 0,
  total_value: 0,
  recent_products: [],
  low_stock_products: [],
  out_of_stock_count: 0,
})
const isLoadingStats = ref(false)

// Methods
const fetchStatistics = async () => {
  isLoadingStats.value = true
  try {
    const data = await $fetch(`${config.public.apiBase}/products/statistics/overview`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
    })
    statistics.value = data
  } catch (error) {
    console.error('Error fetching statistics:', error)
  } finally {
    isLoadingStats.value = false
  }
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

// Initialize auth on mount
onMounted(() => {
  initAuth()
  fetchStatistics()
})

// Computed
const userInitial = computed(() => {
  return user.value?.name?.charAt(0).toUpperCase() || '?'
})

const memberSince = computed(() => {
  if (!user.value?.created_at) return '-'
  const date = new Date(user.value.created_at)
  return date.toLocaleDateString('th-TH', { year: 'numeric', month: 'short' })
})

// Methods
const formatDate = (dateString?: string) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('th-TH', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const handleLogout = async () => {
  await logout()
}
</script>
