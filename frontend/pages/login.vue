<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-4">
    <div class="w-full max-w-md">
      <!-- Card -->
      <div class="card p-8">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600/20 rounded-2xl mb-4">
            <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">เข้าสู่ระบบ</h1>
          <p class="text-slate-400 mt-2">ยินดีต้อนรับกลับมา</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleLogin" class="space-y-5">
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

          <!-- Password -->
          <div>
            <div class="flex justify-between items-center mb-2">
              <label for="password" class="label mb-0">รหัสผ่าน</label>
              <NuxtLink to="/forgot-password" class="text-sm text-primary-400 hover:text-primary-300">
                ลืมรหัสผ่าน?
              </NuxtLink>
            </div>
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
              กำลังดำเนินการ...
            </span>
            <span v-else>เข้าสู่ระบบ</span>
          </button>
        </form>

        <!-- Footer -->
        <p class="mt-6 text-center text-slate-400">
          ยังไม่มีบัญชี?
          <NuxtLink to="/register" class="text-primary-400 hover:text-primary-300 font-medium">
            สมัครสมาชิก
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
const { login, isLoading } = useAuth()
const router = useRouter()
const route = useRoute()

// Form state
const form = reactive({
  email: '',
  password: '',
})

const error = ref('')
const success = ref(route.query.reset === 'success' ? 'รีเซ็ตรหัสผ่านสำเร็จแล้ว กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่' : '')

// Handle login
const handleLogin = async () => {
  error.value = ''

  try {
    await login(form.email, form.password)
    router.push('/dashboard')
  } catch (e: any) {
    error.value = e.data?.message || e.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
  }
}
</script>
