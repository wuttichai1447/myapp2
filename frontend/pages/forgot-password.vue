<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-4">
    <div class="w-full max-w-md">
      <!-- Card -->
      <div class="card p-8">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600/20 rounded-2xl mb-4">
            <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">ลืมรหัสผ่าน</h1>
          <p class="text-slate-400 mt-2">กรุณากรอกอีเมลเพื่อรับลิงก์รีเซ็ตรหัสผ่าน</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleForgotPassword" class="space-y-5">
          <!-- Email -->
          <div>
            <label for="email" class="label">อีเมล</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="input"
              placeholder="your@email.com"
              :disabled="isLoading"
            />
          </div>

          <!-- Success Message -->
          <div v-if="success" class="p-3 rounded-lg bg-green-500/10 border border-green-500/30">
            <p class="text-green-400 text-sm">{{ success }}</p>
          </div>

          <!-- Error Message -->
          <div v-if="error" class="p-3 rounded-lg bg-red-500/10 border border-red-500/30">
            <p class="text-red-400 text-sm">{{ error }}</p>
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            :disabled="isLoading"
            class="btn btn-primary w-full py-3 text-lg"
          >
            <span v-if="isLoading" class="flex items-center justify-center gap-2">
              <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
              กำลังส่ง...
            </span>
            <span v-else>ส่งลิงก์รีเซ็ตรหัสผ่าน</span>
          </button>
        </form>

        <!-- Footer -->
        <p class="mt-6 text-center text-slate-400">
          จำรหัสผ่านได้แล้ว?
          <NuxtLink to="/login" class="text-primary-400 hover:text-primary-300 font-medium">
            เข้าสู่ระบบ
          </NuxtLink>
        </p>
      </div>

      <!-- Back to Home -->
      <p class="mt-6 text-center">
        <NuxtLink to="/" class="text-slate-500 hover:text-slate-400 text-sm">
          ← กลับหน้าหลัก
        </NuxtLink>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
// Page meta
definePageMeta({
  middleware: 'guest',
})

// Composables
const config = useRuntimeConfig()
const router = useRouter()

// Form state
const form = reactive({
  email: '',
})

const error = ref('')
const success = ref('')
const isLoading = ref(false)

// Handle forgot password
const handleForgotPassword = async () => {
  error.value = ''
  success.value = ''
  isLoading.value = true

  try {
    await $fetch(`${config.public.apiBase}/forgot-password`, {
      method: 'POST',
      body: { email: form.email },
    })

    success.value = 'ส่งลิงก์รีเซ็ตรหัสผ่านไปยังอีเมลแล้ว กรุณาตรวจสอบอีเมลของคุณ'
  } catch (e: any) {
    error.value = e.data?.message || e.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
  } finally {
    isLoading.value = false
  }
}
</script>
