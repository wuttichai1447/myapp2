<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-4">
    <div class="w-full max-w-md">
      <!-- Card -->
      <div class="card p-8">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600/20 rounded-2xl mb-4">
            <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">สมัครสมาชิก</h1>
          <p class="text-slate-400 mt-2">สร้างบัญชีใหม่</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleRegister" class="space-y-5">
          <!-- Name -->
          <div>
            <label for="name" class="label">ชื่อ</label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="input"
              placeholder="ชื่อของคุณ"
              :disabled="isLoading"
            />
          </div>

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
            <label for="password" class="label">รหัสผ่าน</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              minlength="8"
              class="input"
              placeholder="อย่างน้อย 8 ตัวอักษร"
              :disabled="isLoading"
            />
          </div>

          <!-- Confirm Password -->
          <div>
            <label for="password_confirmation" class="label">ยืนยันรหัสผ่าน</label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              required
              class="input"
              placeholder="กรอกรหัสผ่านอีกครั้ง"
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
              กำลังดำเนินการ...
            </span>
            <span v-else>สมัครสมาชิก</span>
          </button>
        </form>

        <!-- Footer -->
        <p class="mt-6 text-center text-slate-400">
          มีบัญชีอยู่แล้ว?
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
const { register, isLoading } = useAuth()
const router = useRouter()

// Form state
const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const error = ref('')

// Handle register
const handleRegister = async () => {
  error.value = ''

  // Validate password match
  if (form.password !== form.password_confirmation) {
    error.value = 'รหัสผ่านไม่ตรงกัน'
    return
  }

  try {
    await register(form.name, form.email, form.password, form.password_confirmation)
    router.push('/dashboard')
  } catch (e: any) {
    error.value = e.data?.message || e.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
  }
}
</script>
