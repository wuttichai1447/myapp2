<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4">
    <div class="text-center">
      <!-- Logo / Hero -->
      <div class="mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-primary-600/20 rounded-2xl mb-6">
          <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        </div>
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
          My App
        </h1>
        <p class="text-xl text-slate-400 max-w-md mx-auto">
          Fullstack Web Application ด้วย Nuxt.js + Laravel
        </p>
      </div>

      <!-- Features -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl mx-auto mb-10">
        <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
          <div class="text-primary-400 mb-2">
            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </div>
          <h3 class="text-white font-medium">Secure Auth</h3>
          <p class="text-sm text-slate-400">Laravel Sanctum</p>
        </div>
        <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
          <div class="text-primary-400 mb-2">
            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <h3 class="text-white font-medium">Fast & Modern</h3>
          <p class="text-sm text-slate-400">Nuxt 3 + Vue 3</p>
        </div>
        <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
          <div class="text-primary-400 mb-2">
            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
            </svg>
          </div>
          <h3 class="text-white font-medium">Beautiful UI</h3>
          <p class="text-sm text-slate-400">Tailwind CSS</p>
        </div>
      </div>

      <!-- CTA Buttons -->
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <NuxtLink 
          to="/login" 
          class="btn btn-primary px-8 py-3 text-lg"
        >
          เข้าสู่ระบบ
        </NuxtLink>
        <NuxtLink 
          to="/register" 
          class="btn btn-secondary px-8 py-3 text-lg"
        >
          สมัครสมาชิก
        </NuxtLink>
      </div>

      <!-- Footer -->
      <p class="mt-12 text-slate-500 text-sm">
        Powered by Nuxt.js + Laravel
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
// Initialize auth to check if user is already logged in
const { initAuth, isAuthenticated } = useAuth()
const router = useRouter()

onMounted(() => {
  initAuth()
  if (isAuthenticated.value) {
    router.push('/dashboard')
  }
})
</script>
