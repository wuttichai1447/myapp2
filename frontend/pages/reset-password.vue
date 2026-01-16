<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-4">
    <div class="w-full max-w-md">
      <!-- Card -->
      <div class="card p-8">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600/20 rounded-2xl mb-4">
            <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">รีเซ็ตรหัสผ่าน</h1>
          <p class="text-slate-400 mt-2">กรุณากรอกรหัสผ่านใหม่</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleResetPassword" class="space-y-5">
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

          <!-- Token -->
          <div>
            <label for="token" class="label">Token</label>
            <input
              id="token"
              v-model="form.token"
              type="text"
              required
              class="input"
              placeholder="Token จากอีเมล"
              :disabled="isLoading"
            />
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="label">รหัสผ่านใหม่</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              class="input"
              placeholder="••••••••"
              :disabled="isLoading"
            />
          </div>

          <!-- Password Confirmation -->
          <div>
            <label for="password_confirmation" class="label">ยืนยันรหัสผ่าน</label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              required
              class="input"
              placeholder="••••••••"
              :disabled="isLoading"
            />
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
              กำลังรีเซ็ต...
            </span>
            <span v-else>รีเซ็ตรหัสผ่าน</span>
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

// Get token and email from query
const route = useRoute()
const email = route.query.email as string || ''
const token = route.query.token as string || ''

// Form state
const form = reactive({
  email: email,
  token: token,
  password: '',
  password_confirmation: '',
})

const error = ref('')
const isLoading = ref(false)

// Handle reset password
const handleResetPassword = async () => {
  error.value = ''
  isLoading.value = true

  try {
    await $fetch(`${config.public.apiBase}/reset-password`, {
      method: 'POST',
      body: form,
    })

    // Redirect to login on success
    router.push('/login?reset=success')
  } catch (e: any) {
    error.value = e.data?.message || e.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
  } finally {
    isLoading.value = false
  }
}
</script>
