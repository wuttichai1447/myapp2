<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation -->
    <nav class="bg-slate-800/80 backdrop-blur-lg border-b border-slate-700 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center gap-3">
            <NuxtLink to="/products" class="flex items-center gap-3">
              <div class="w-10 h-10 bg-primary-600/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <span class="text-xl font-bold text-white">My App</span>
            </NuxtLink>
          </div>
          <NuxtLink to="/products" class="text-slate-400 hover:text-white">← กลับ</NuxtLink>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="card p-8">
        <h1 class="text-2xl font-bold text-white mb-6">เพิ่มสินค้าใหม่</h1>

        <form @submit.prevent="handleSubmit" class="space-y-5">
          <!-- Name -->
          <div>
            <label for="name" class="label">ชื่อสินค้า *</label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="input"
              placeholder="ชื่อสินค้า"
              :disabled="isSubmitting"
            />
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="label">รายละเอียด</label>
            <textarea
              id="description"
              v-model="form.description"
              rows="4"
              class="input"
              placeholder="รายละเอียดสินค้า"
              :disabled="isSubmitting"
            ></textarea>
          </div>

          <!-- Price & Stock -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label for="price" class="label">ราคา *</label>
              <input
                id="price"
                v-model.number="form.price"
                type="number"
                step="0.01"
                min="0"
                required
                class="input"
                placeholder="0.00"
                :disabled="isSubmitting"
              />
            </div>
            <div>
              <label for="stock" class="label">จำนวนคงเหลือ *</label>
              <input
                id="stock"
                v-model.number="form.stock"
                type="number"
                min="0"
                required
                class="input"
                placeholder="0"
                :disabled="isSubmitting"
              />
            </div>
          </div>

          <!-- Image Upload -->
          <div>
            <label class="label">รูปภาพสินค้า</label>
            
            <!-- Upload Area -->
            <div
              class="mt-2 border-2 border-dashed border-slate-600 rounded-lg p-6 text-center transition-colors"
              :class="isDragging ? 'border-primary-400 bg-primary-500/10' : 'hover:border-slate-500'"
              @dragover.prevent="isDragging = true"
              @dragleave.prevent="isDragging = false"
              @drop.prevent="handleDrop"
            >
              <input
                ref="fileInput"
                type="file"
                accept="image/*"
                class="hidden"
                @change="handleFileSelect"
                :disabled="isSubmitting || isUploading"
              />
              
              <div v-if="!form.image && !isUploading" class="space-y-4">
                <svg class="w-12 h-12 text-slate-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <div>
                  <button
                    type="button"
                    @click="$refs.fileInput.click()"
                    class="text-primary-400 hover:text-primary-300 font-medium"
                    :disabled="isSubmitting"
                  >
                    คลิกเพื่อเลือกรูปภาพ
                  </button>
                  <span class="text-slate-400"> หรือลากวางที่นี่</span>
                </div>
                <p class="text-sm text-slate-500">รองรับไฟล์: JPG, PNG, GIF, WEBP (สูงสุด 5MB)</p>
              </div>
              
              <div v-if="isUploading" class="space-y-4">
                <svg class="animate-spin h-12 w-12 text-primary-400 mx-auto" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <p class="text-slate-400">กำลังอัปโหลด...</p>
              </div>
            </div>

            <!-- Image Preview -->
            <div v-if="form.image" class="mt-4">
              <div class="relative w-full h-64 bg-slate-700 rounded-lg overflow-hidden group">
                <img
                  :src="form.image"
                  alt="Preview"
                  class="w-full h-full object-cover"
                  @error="handleImageError"
                />
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
                  <button
                    type="button"
                    @click="$refs.fileInput.click()"
                    class="px-4 py-2 bg-primary-600 hover:bg-primary-500 rounded-lg text-white font-medium"
                    :disabled="isSubmitting || isUploading"
                  >
                    เปลี่ยนรูป
                  </button>
                  <button
                    type="button"
                    @click="form.image = ''"
                    class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded-lg text-white font-medium"
                    :disabled="isSubmitting || isUploading"
                  >
                    ลบรูป
                  </button>
                </div>
              </div>
            </div>

            <!-- URL Input (Alternative) -->
            <div class="mt-4">
              <label for="image_url" class="text-sm text-slate-400">หรือใส่ URL รูปภาพ</label>
              <input
                id="image_url"
                v-model="imageUrl"
                type="url"
                class="input mt-1"
                placeholder="https://example.com/image.jpg"
                :disabled="isSubmitting || isUploading || !!form.image"
                @blur="handleUrlInput"
              />
            </div>
          </div>

          <!-- Is Active -->
          <div class="flex items-center gap-3">
            <input
              id="is_active"
              v-model="form.is_active"
              type="checkbox"
              class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-primary-600 focus:ring-primary-500"
              :disabled="isSubmitting"
            />
            <label for="is_active" class="text-slate-300">เปิดใช้งานสินค้านี้</label>
          </div>

          <!-- Error Message -->
          <div v-if="error" class="p-3 rounded-lg bg-red-500/10 border border-red-500/30">
            <p class="text-red-400 text-sm">{{ error }}</p>
          </div>

          <!-- Submit Button -->
          <div class="flex gap-4">
            <NuxtLink to="/products" class="btn btn-secondary flex-1">
              ยกเลิก
            </NuxtLink>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="btn btn-primary flex-1"
            >
              <span v-if="isSubmitting" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                กำลังบันทึก...
              </span>
              <span v-else>บันทึกสินค้า</span>
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
// Page meta
definePageMeta({
  middleware: 'auth',
})

// Composables
const { token } = useAuth()
const config = useRuntimeConfig()
const router = useRouter()

// Form state
const form = reactive({
  name: '',
  description: '',
  price: 0,
  stock: 0,
  image: '',
  is_active: true,
})

const error = ref('')
const isSubmitting = ref(false)
const isUploading = ref(false)
const isDragging = ref(false)
const imageUrl = ref('')
const fileInput = ref<HTMLInputElement | null>(null)

// Methods
const handleSubmit = async () => {
  error.value = ''
  isSubmitting.value = true

  try {
    // เตรียมข้อมูลให้ถูกต้อง
    const payload = {
      name: form.name,
      description: form.description || null,
      price: parseFloat(form.price.toString()),
      stock: parseInt(form.stock.toString()),
      image: form.image || null,
      is_active: form.is_active,
    }

    const response = await $fetch(`${config.public.apiBase}/products`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
      },
      body: payload,
    })

    router.push(`/products/${response.product.id}`)
  } catch (e: any) {
    console.error('Error creating product:', e)
    
    // แสดง error message ที่ชัดเจน
    if (e.data?.errors) {
      const errorMessages = Object.values(e.data.errors).flat()
      error.value = errorMessages.join(', ') || 'ข้อมูลไม่ถูกต้อง'
    } else if (e.data?.message) {
      error.value = e.data.message
    } else if (e.message) {
      error.value = e.message
    } else {
      error.value = 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
    }
  } finally {
    isSubmitting.value = false
  }
}

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.style.display = 'none'
}

const handleFileSelect = async (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  if (file) {
    await uploadImage(file)
  }
}

const handleDrop = async (event: DragEvent) => {
  isDragging.value = false
  const file = event.dataTransfer?.files[0]
  if (file && file.type.startsWith('image/')) {
    await uploadImage(file)
  }
}

const uploadImage = async (file: File) => {
  // ตรวจสอบขนาดไฟล์ (5MB)
  if (file.size > 5 * 1024 * 1024) {
    error.value = 'ไฟล์รูปภาพต้องไม่เกิน 5MB'
    return
  }

  isUploading.value = true
  error.value = ''

  try {
    const formData = new FormData()
    formData.append('image', file)

    const response = await $fetch(`${config.public.apiBase}/upload/image`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
      body: formData,
    })

    form.image = response.url
    imageUrl.value = ''
  } catch (e: any) {
    console.error('Error uploading image:', e)
    error.value = e.data?.message || e.message || 'เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ'
  } finally {
    isUploading.value = false
  }
}

const handleUrlInput = () => {
  if (imageUrl.value && !form.image) {
    form.image = imageUrl.value
  }
}
</script>
