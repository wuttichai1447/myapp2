<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation -->
    <nav class="bg-slate-800/80 backdrop-blur-lg border-b border-slate-700 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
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

          <!-- User Menu -->
          <div class="flex items-center gap-4">
            <NuxtLink to="/dashboard" class="text-slate-400 hover:text-white">
              Dashboard
            </NuxtLink>
            <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold">
              {{ userInitial }}
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">จัดการโปรไฟล์</h1>
        <p class="text-slate-400">อัปเดตข้อมูลส่วนตัวและรหัสผ่าน</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Update Profile Card -->
        <div class="card p-6">
          <h2 class="text-xl font-bold text-white mb-6">ข้อมูลส่วนตัว</h2>

          <form @submit.prevent="handleUpdateProfile" class="space-y-5">
            <!-- Name -->
            <div>
              <label for="name" class="label">ชื่อ</label>
              <input
                id="name"
                v-model="profileForm.name"
                type="text"
                required
                class="input"
                placeholder="ชื่อของคุณ"
                :disabled="isUpdating"
              />
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="label">อีเมล</label>
              <input
                id="email"
                v-model="profileForm.email"
                type="email"
                required
                class="input"
                placeholder="your@email.com"
                :disabled="isUpdating"
              />
            </div>

            <!-- Success Message -->
            <div v-if="profileSuccess" class="p-3 rounded-lg bg-green-500/10 border border-green-500/30">
              <p class="text-green-400 text-sm">{{ profileSuccess }}</p>
            </div>

            <!-- Error Message -->
            <div v-if="profileError" class="p-3 rounded-lg bg-red-500/10 border border-red-500/30">
              <p class="text-red-400 text-sm">{{ profileError }}</p>
            </div>

            <!-- Submit Button -->
            <button
              type="submit"
              :disabled="isUpdating"
              class="btn btn-primary w-full"
            >
              <span v-if="isUpdating" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                กำลังบันทึก...
              </span>
              <span v-else>บันทึกข้อมูล</span>
            </button>
          </form>
        </div>

        <!-- Change Password Card -->
        <div class="card p-6">
          <h2 class="text-xl font-bold text-white mb-6">เปลี่ยนรหัสผ่าน</h2>

          <form @submit.prevent="handleUpdatePassword" class="space-y-5">
            <!-- Current Password -->
            <div>
              <label for="current_password" class="label">รหัสผ่านปัจจุบัน</label>
              <input
                id="current_password"
                v-model="passwordForm.current_password"
                type="password"
                required
                class="input"
                placeholder="••••••••"
                :disabled="isUpdatingPassword"
              />
            </div>

            <!-- New Password -->
            <div>
              <label for="new_password" class="label">รหัสผ่านใหม่</label>
              <input
                id="new_password"
                v-model="passwordForm.password"
                type="password"
                required
                class="input"
                placeholder="••••••••"
                :disabled="isUpdatingPassword"
              />
            </div>

            <!-- Confirm Password -->
            <div>
              <label for="password_confirmation" class="label">ยืนยันรหัสผ่าน</label>
              <input
                id="password_confirmation"
                v-model="passwordForm.password_confirmation"
                type="password"
                required
                class="input"
                placeholder="••••••••"
                :disabled="isUpdatingPassword"
              />
            </div>

            <!-- Success Message -->
            <div v-if="passwordSuccess" class="p-3 rounded-lg bg-green-500/10 border border-green-500/30">
              <p class="text-green-400 text-sm">{{ passwordSuccess }}</p>
            </div>

            <!-- Error Message -->
            <div v-if="passwordError" class="p-3 rounded-lg bg-red-500/10 border border-red-500/30">
              <p class="text-red-400 text-sm">{{ passwordError }}</p>
            </div>

            <!-- Submit Button -->
            <button
              type="submit"
              :disabled="isUpdatingPassword"
              class="btn btn-primary w-full"
            >
              <span v-if="isUpdatingPassword" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                กำลังเปลี่ยน...
              </span>
              <span v-else>เปลี่ยนรหัสผ่าน</span>
            </button>
          </form>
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
const { user, token, fetchUser } = useAuth()
const config = useRuntimeConfig()
const router = useRouter()

// Initialize auth on mount
onMounted(async () => {
  await fetchUser()
  if (user.value) {
    profileForm.name = user.value.name
    profileForm.email = user.value.email
  }
})

// Computed
const userInitial = computed(() => {
  return user.value?.name?.charAt(0).toUpperCase() || '?'
})

// Profile Form
const profileForm = reactive({
  name: '',
  email: '',
})

const profileError = ref('')
const profileSuccess = ref('')
const isUpdating = ref(false)

// Password Form
const passwordForm = reactive({
  current_password: '',
  password: '',
  password_confirmation: '',
})

const passwordError = ref('')
const passwordSuccess = ref('')
const isUpdatingPassword = ref(false)

// Methods
const handleUpdateProfile = async () => {
  profileError.value = ''
  profileSuccess.value = ''
  isUpdating.value = true

  try {
    const response = await $fetch(`${config.public.apiBase}/profile`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
      body: profileForm,
    })

    profileSuccess.value = response.message
    await fetchUser() // Refresh user data
  } catch (e: any) {
    profileError.value = e.data?.message || e.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
  } finally {
    isUpdating.value = false
  }
}

const handleUpdatePassword = async () => {
  passwordError.value = ''
  passwordSuccess.value = ''
  isUpdatingPassword.value = true

  try {
    const response = await $fetch(`${config.public.apiBase}/profile/password`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
      body: passwordForm,
    })

    passwordSuccess.value = response.message
    // Clear form
    passwordForm.current_password = ''
    passwordForm.password = ''
    passwordForm.password_confirmation = ''
  } catch (e: any) {
    passwordError.value = e.data?.message || e.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'
  } finally {
    isUpdatingPassword.value = false
  }
}
</script>
